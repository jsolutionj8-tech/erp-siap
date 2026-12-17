<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Penulis .xlsx satu lembar yang ringan untuk laporan besar (baris ditulis langsung ke berkas sementara).
 * Gaya sel: 0 teks, 1 kepala, 2 angka #.##0, 3 angka 1 desimal, 4 judul, 5-7 = 0/2/3 tebal (baris total).
 */
class Xlsx_sederhana
{
	private $fh;
	private $lembar;
	private $n = 0;

	/** $lebar: lebar tiap kolom; $beku: jumlah baris atas yang dibekukan. */
	public function mulai($lebar, $beku)
	{
		$this->lembar = tempnam(sys_get_temp_dir(), 'xls');
		$this->fh = fopen($this->lembar, 'wb');
		$this->n = 0;
		$x = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
			. '<sheetViews><sheetView workbookViewId="0"><pane ySplit="' . $beku . '" topLeftCell="A' . ($beku + 1) . '" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews><cols>';
		foreach (array_values($lebar) as $i => $w) $x .= '<col min="' . ($i + 1) . '" max="' . ($i + 1) . '" width="' . $w . '" customWidth="1"/>';
		fwrite($this->fh, $x . '</cols><sheetData>');
	}

	private function kolom($i)
	{
		$s = '';
		for ($i++; $i > 0; $i = intdiv($i - 1, 26)) $s = chr(65 + ($i - 1) % 26) . $s;
		return $s;
	}

	/** $gaya: satu gaya untuk semua sel atau array per kolom. Angka (int/float) ditulis sebagai angka. */
	public function baris($isi, $gaya = 0)
	{
		$this->n++;
		$x = '<row r="' . $this->n . '">';
		foreach (array_values($isi) as $i => $v) {
			if ($v === null || $v === '') continue;
			$g = is_array($gaya) ? $gaya[$i] : $gaya;
			$ref = '<c r="' . $this->kolom($i) . $this->n . '" s="' . $g . '"';
			if (is_int($v) || is_float($v)) {
				$x .= $ref . '><v>' . json_encode($v) . '</v></c>';
			} else {
				$v = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', $v);
				$x .= $ref . ' t="inlineStr"><is><t xml:space="preserve">' . htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</t></is></c>';
			}
		}
		fwrite($this->fh, $x . '</row>');
	}

	public function kirim($namaBerkas, $namaLembar)
	{
		fwrite($this->fh, '</sheetData></worksheet>');
		fclose($this->fh);
		$u = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
		$m = 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';
		$o = 'http://schemas.openxmlformats.org/officeDocument/2006/relationships';
		$p = 'http://schemas.openxmlformats.org/package/2006';
		$t = 'application/vnd.openxmlformats-officedocument.spreadsheetml.';
		$sel = '';
		foreach (array(array(0, 0, 0), array(0, 1, 2), array(3, 0, 0), array(164, 0, 0), array(0, 2, 0), array(0, 3, 3), array(3, 3, 3), array(164, 3, 3)) as $g) {
			$sel .= '<xf numFmtId="' . $g[0] . '" fontId="' . $g[1] . '" fillId="' . $g[2] . '" borderId="0" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1"/>';
		}
		$huruf = function ($tebal, $ukuran, $warna) {
			return '<font>' . ($tebal ? '<b/>' : '') . '<sz val="' . $ukuran . '"/>' . ($warna ? '<color rgb="' . $warna . '"/>' : '') . '<name val="Calibri"/></font>';
		};
		$isi = function ($warna) { return '<fill><patternFill patternType="solid"><fgColor rgb="' . $warna . '"/></patternFill></fill>'; };

		$zipnya = tempnam(sys_get_temp_dir(), 'xlz');
		$z = new ZipArchive();
		$z->open($zipnya, ZipArchive::OVERWRITE);
		$z->addFromString('[Content_Types].xml', $u . '<Types xmlns="' . $p . '/content-types">'
			. '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/>'
			. '<Override PartName="/xl/workbook.xml" ContentType="' . $t . 'sheet.main+xml"/>'
			. '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="' . $t . 'worksheet+xml"/>'
			. '<Override PartName="/xl/styles.xml" ContentType="' . $t . 'styles+xml"/></Types>');
		$z->addFromString('_rels/.rels', $u . '<Relationships xmlns="' . $p . '/relationships"><Relationship Id="rId1" Type="' . $o . '/officeDocument" Target="xl/workbook.xml"/></Relationships>');
		$z->addFromString('xl/workbook.xml', $u . '<workbook xmlns="' . $m . '" xmlns:r="' . $o . '"><sheets><sheet name="' . htmlspecialchars(substr($namaLembar, 0, 31), ENT_QUOTES) . '" sheetId="1" r:id="rId1"/></sheets></workbook>');
		$z->addFromString('xl/_rels/workbook.xml.rels', $u . '<Relationships xmlns="' . $p . '/relationships">'
			. '<Relationship Id="rId1" Type="' . $o . '/worksheet" Target="worksheets/sheet1.xml"/><Relationship Id="rId2" Type="' . $o . '/styles" Target="styles.xml"/></Relationships>');
		$z->addFromString('xl/styles.xml', $u . '<styleSheet xmlns="' . $m . '"><numFmts count="1"><numFmt numFmtId="164" formatCode="#,##0.0"/></numFmts>'
			. '<fonts count="4">' . $huruf(0, 10, '') . $huruf(1, 10, 'FFFFFFFF') . $huruf(1, 14, 'FF154D31') . $huruf(1, 10, '') . '</fonts>'
			. '<fills count="4"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill>' . $isi('FF1F6B45') . $isi('FFE7F3EC') . '</fills>'
			. '<borders count="1"><border/></borders><cellStyleXfs count="1"><xf/></cellStyleXfs><cellXfs count="8">' . $sel . '</cellXfs></styleSheet>');
		$z->addFile($this->lembar, 'xl/worksheets/sheet1.xml');
		$z->close();
		while (ob_get_level() > 0) ob_end_clean();
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="' . $namaBerkas . '"');
		header('Content-Length: ' . filesize($zipnya));
		readfile($zipnya);
		unlink($zipnya);
		unlink($this->lembar);
		exit;
	}
}
