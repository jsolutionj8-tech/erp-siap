<?php

define('FPDF_FONTPATH', '../../../font/');
require_once('pdftable.inc.php');

class PDF extends PDFTable
{

	var $iswatermark = 0;


	function __construct($orientation = 'P', $unit = 'mm', $format = 'LETTER')
	{
		PDFTable::__construct($orientation, $unit, $format);
		$this->AddFont('verdana');
		//$this->AddFont('verdana');
		$this->AddFont('verdana', 'B');
		/*$this->AddFont('vni_times', 'I');
	$this->AddFont('vni_times', 'BI');
	$this->AddFont('vni_helve', 'B');*/
		$this->SetAuthor('Pham Minh Dung');
		$this->AliasNbPages();
		$this->CI = &get_instance();
		$this->CI->load->model('master');
	}

	function setHeader($txt, $_iswatermark = 0)
	{
		$this->setTextHeader = $txt;
		$this->iswatermark = $_iswatermark;
	}
	function Header()
	{
		parent::Header();
		$this->setStyle('small');
		$this->x = $this->left;
		$this->y = $this->top - $this->getLineHeight() - 0.5;
		$time = date('d/m/Y');
		$html = $this->setTextHeader;
		if ($this->iswatermark == 1) {
			$html .= $this->RotatedText($this->width / 3, $this->top + 160, 'DUPLICATE', 45);
		}
		$this->htmltable($html, 0);
		$this->Ln(1);

		// /$this->y = $this->top;
	}


	function setFooter($txt)
	{
		$this->setTextFooter = $txt;
	}

	function setType($txt = '')
	{

		$this->setTextType = $txt;
	}

	/**
	 * Logo untuk semua cetakan PDF: img/erp-siap-favicon.png.
	 * FPDF 1.6 tidak mendukung PNG transparan, jadi file itu diratakan ke latar putih
	 * dan disimpan sebagai JPG (dibuat ulang otomatis bila file PNG-nya diganti).
	 * Jika gagal, kembali ke logo PT dari tabel setup_perusahaan.
	 */
	function siapLogo()
	{
		static $cached = null;
		if ($cached !== null) return $cached;

		$src = FCPATH . 'img/erp-siap-favicon.png';
		$jpg = FCPATH . 'img/erp-siap-favicon-pdf.jpg';
		if (is_file($src) && function_exists('imagecreatefrompng')) {
			if (!is_file($jpg) || filemtime($jpg) < filemtime($src)) {
				$im = @imagecreatefrompng($src);
				if ($im) {
					$w = imagesx($im);
					$h = imagesy($im);
					$out = imagecreatetruecolor($w, $h);
					imagefill($out, 0, 0, imagecolorallocate($out, 255, 255, 255));
					imagecopy($out, $im, 0, 0, 0, 0, $w, $h);
					@imagejpeg($out, $jpg, 95);
					imagedestroy($im);
					imagedestroy($out);
				}
			}
			if (is_file($jpg)) return $cached = $jpg;
		}
		return $cached = $this->CI->master->get_logo('jpg');
	}

	/**
	 * Gambar logo di pojok kiri atas. $w = lebar kotak logo lama (50/60 mm);
	 * logo baru dibuat ~40% dari itu (20-24 mm) supaya tidak menutupi isi cetakan.
	 */
	function siapDrawLogo($x, $y, $w)
	{
		$logo = $this->siapLogo();
		if ($logo === '' || $logo === null) return;
		$this->Image($logo, $x, $y, 0, round($w * 0.4, 1), 'JPG');
	}

	function Footer()
	{
		$this->setStyle('small');
		$this->x = $this->left;
		$this->y = $this->bottom + 0.5;
		//$version = getvar('Version');
		$page = 'Halaman ' . $this->PageNo() . '/{nb}';
		$date = date("d/m/Y");
		$this->Ln(3);
		if ($this->setTextFooter == 'hide') {
			$html = "";
			$this->htmltable($html, 0);
		} else if ($this->setTextFooter == 'kwitansi') {
			$html = "";
			$this->htmltable($html, 0);
			$this->siapDrawLogo(5, 8, 60);
		} else if ($this->setTextFooter == 'hide_footer') {
			$this->siapDrawLogo(5, 4, 60);
			$html = $this->setTextFooter;
			$this->htmltable($html, 0);
		} else {
			$this->siapDrawLogo(5, 2, 50);
			$html = $this->setTextFooter;
			$this->htmltable($html, 0);
			$this->Ln(3);
			$this->hr();
			$tipe = "";
			if (isset($this->setTextType) && !empty($this->setTextType)) {
				$tipe = $this->setTextType;
			}
			$html = "
		<table width=$this->width><tr>
			<td alig=left nowrap>$date</td>
			<td align=center nowrap>$tipe</td>
			<td align=right nowrap >$page</td>
		</tr></table>
		";
			$this->htmltable($html, 0);
		}
	}

	/**
	 * @@desc Xuat ra chi thi cho phep download file
	 */
	function download($name)
	{
		$user = getvar('UserName');
		$folder = "temp/$user/";
		$name = $name . '_' . date('y-m-d_His') . '.pdf';
		$file = $folder . $name;
		$this->Output($file, 'F');
		message("In th&#224;nh c&#244;ng!<ul><li>Click chu&#7897;t tr&#225;i v&#224;o t&#234;n file &#273;&#7875; m&#7903; file tr&#234;n c&#7917;a s&#7893; m&#7899;i.<li>Click chu&#7897;t ph&#7843;i v&#224;o t&#234;n file v&#224; ch&#7885;n <b>Save target as...</b> &#273;&#7875; l&#432;u file.</ul><center><a href='get.php?f=$name' target=_blank>$name</a></center>");
	}

	/**
	 * @desc Thiet lap style dinh truoc
	 */
	function setStyle($style = 'normal')
	{
		switch ($style) {
			case 'title':
				$this->SetFont('verdana', '', 19);
				break;
			case 'small':
				$this->SetFont('verdana', '', 8);
				break;
			case 'watermark':
				$this->SetFont('verdana', '', 60);
				break;
			case 'normal':
			default:
				$this->SetFont('verdana', '', 12);
		}
	}

	function text($w, $txt, $border = 0, $align = 'J', $fill = 0)
	{
		FPDF::MultiCell($w, $this->FontSizePt / 2, $txt, $border, $align, $fill);
	}

	/**
	 * @desc Xuat ra dong chu xac dinh nguoi nhap du lieu tren form
	 */
	function makeSecurityString()
	{
		/*$this->setStyle('small');
	$this->x = $this->left;
	$user = getvar('UserName');
	$time = date('d/m/Y');
	$edit = getstr('EditBy');
	$date = getstr('Updated');
	$input = "Nha�p b��i [$edit] nga�y $date";
	$print = "In b��i [$user] nga�y $time";
	$print = $edit? "$input. $print":$print;
	$version = getvar('Version');
	$html = "
	<table width=$this->width><tr>
		<td nowrap>Co�ng ty TNHH Quo�c Da�n</td>
		<td align=center nowrap>$print</td>
		<td align=right nowrap>$version</td>
	</tr></table>
	";
	$this->hr();
	$this->htmltable($html);*/
	}

	/**
	 * @desc Ve mot duong ngang toan chieu trang giay
	 */
	function hr()
	{
		$this->Line($this->left, $this->y, $this->right, $this->y);
	}

	/**
	 * @desc Xuat ra phan ket thuc cua form va ve hinh chu nhat bao quanh form
	 */
	function formBox()
	{
		$this->Ln(3);
		$this->setStyle();
		$table = "<table width=$this->width><tr>
		<td align=center height=35 valign=top>Ng���i la�p bie�u
		<td align=center valign=top>Ke� toa�n tr���ng
		<td align=center valign=top>Thu� tr���ng ��n v�
		</table>";
		$this->htmltable($table);
	}

	/**
	 * @return array
	 * @desc Xac dinh kich thuoc cac cot tuong ung voi data
	 */
	function _getColumnSize($data, $size = array())
	{
		if (is_array(current($data))) {
			foreach ($data as $row) {
				foreach ($row as $i => $txt) {
					$wtxt = $this->GetStringWidth($txt) + 2;
					if (!isset($size[$i]) || $size[$i] < $wtxt) $size[$i] = $wtxt;
				}
			}
		} elseif (is_array($data)) {
			foreach ($data as $i => $txt) {
				$wtxt = $this->GetStringWidth($txt) + 2;
				if (!isset($size[$i]) || $size[$i] < $wtxt) $size[$i] = $wtxt;
			}
		}
		return $size;
	}

	function watermarkText($x, $y, $txt)
	{
		parent::Text($x, $y, $txt);
	}

	function Rotate($angle, $x = -1, $y = -1)
	{
		parent::Rotate($angle, $x, $y);
	}

	function RotatedText($x, $y, $txt, $angle)
	{
		//Text rotated around its origin
		$this->setStyle('watermark');
		$this->SetWColor('#D3D3D3');
		$this->Rotate($angle, $x, $y);
		$this->watermarkText($x, $y, $txt);
		$this->Rotate(0);
	}
} //end of class
