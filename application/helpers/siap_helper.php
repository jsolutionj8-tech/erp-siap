<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * Helper umum SIAP.
 */

if ( ! function_exists('siap_safe_filename'))
{
	/**
	 * Bersihkan nama file upload & cek ekstensinya.
	 *
	 * - Membuang path (../, \), karakter aneh, dan ekstensi ganda berbahaya (shell.php.pdf).
	 * - Mengembalikan FALSE bila ekstensi tidak diizinkan.
	 *
	 * @param string $name     nama file asli dari $_FILES[...]['name']
	 * @param array  $allowed  daftar ekstensi yang diizinkan, huruf kecil, tanpa titik
	 * @return string|false
	 */
	function siap_safe_filename($name, array $allowed)
	{
		$name = basename(str_replace('\\', '/', (string) $name));
		$ext  = strtolower(pathinfo($name, PATHINFO_EXTENSION));
		if ($ext === '' || ! in_array($ext, $allowed, TRUE)) {
			return FALSE;
		}
		$base = pathinfo($name, PATHINFO_FILENAME);
		// titik di nama dasar diganti "_" agar tidak ada ekstensi ganda
		$base = preg_replace('/[^A-Za-z0-9_\-]+/', '_', $base);
		$base = trim($base, '_');
		if ($base === '') {
			$base = 'file';
		}
		return substr($base, 0, 120) . '.' . $ext;
	}
}

if ( ! function_exists('siap_upload_types'))
{
	/** Daftar ekstensi standar per jenis upload. */
	function siap_upload_types($jenis = 'dokumen')
	{
		$map = array(
			'dokumen' => array('pdf', 'jpg', 'jpeg', 'png', 'gif', 'doc', 'docx', 'xls', 'xlsx'),
			'excel'   => array('xls', 'xlsx', 'csv'),
			'gambar'  => array('jpg', 'jpeg', 'png', 'gif'),
			'zip'     => array('zip'),
		);
		return isset($map[$jenis]) ? $map[$jenis] : $map['dokumen'];
	}
}

if ( ! function_exists('e'))
{
	/** Escape output HTML (cegah XSS). Pakai: <?php echo e($row->nama); ?> */
	function e($value)
	{
		return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
	}
}
