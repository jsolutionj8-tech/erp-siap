<?php
/**
 * Beranda SIAP (di-include dari mainmenu.php bila tidak ada $view).
 * Memakai $siap_modules, $siap_can, $siap_user dari mainmenu.php.
 */
$siap_desc = array(
  'dashboard'  => 'Grafik hasil, komparasi, output pemanen & audit',
  'payroll'    => 'Biodata karyawan, absensi, cuti, gaji & pajak',
  'accounting' => 'Jurnal, kas/bank, buku besar & laporan keuangan',
  'inventory'  => 'Barang, gudang, PR/PO, penerimaan & pengeluaran',
  'pabrik'     => 'Timbangan TBS, produksi CPO/PK & perawatan',
  'teknik'     => 'Perawatan mesin, kendaraan & alat berat',
  'spk'        => 'Surat Perintah Kerja, kontraktor & BAHP',
  'sales'      => 'Kontrak penjualan, DO, surat jalan & invoice',
  'landclear'  => 'Pembebasan lahan, persil & land clearing',
);
$bulan = array(1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');
$hari  = array('Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu');
$jam = (int) date('G');
$sapa = $jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 19 ? 'Selamat sore' : 'Selamat malam'));
$nama_depan = trim(strtok(ucwords(strtolower((string) $siap_user['nama'])), ' '));
?>
<section class="siap-hero">
  <div>
    <h1><?php echo $sapa . ', ' . htmlspecialchars($nama_depan); ?> 👋</h1>
    <p>Selamat datang di SIAP. Pilih modul di bawah atau gunakan menu di samping.</p>
  </div>
  <div class="siap-hero-date">
    <?php echo $hari[(int) date('w')]; ?>
    <strong><?php echo date('j') . ' ' . $bulan[(int) date('n')] . ' ' . date('Y'); ?></strong>
  </div>
</section>

<h2 class="siap-section-title">Modul Anda</h2>
<div class="siap-tiles">
  <?php $ada = 0;
  foreach ($siap_modules as $m) {
    if (!$siap_can($m[0])) continue;
    $ada++; ?>
    <a class="siap-tile" href="<?php echo site_url($m[1]); ?>">
      <span class="siap-tile-icon"><i class="fa <?php echo $m[3]; ?>"></i></span>
      <span>
        <strong><?php echo $m[2]; ?></strong>
        <small><?php echo isset($siap_desc[$m[1]]) ? $siap_desc[$m[1]] : ''; ?></small>
      </span>
    </a>
  <?php } ?>
</div>
<?php if ($ada <= 1) { ?>
  <div class="siap-empty">Anda belum memiliki akses ke modul operasional. Hubungi administrator untuk pengaturan hak akses.</div>
<?php } ?>

<h2 class="siap-section-title">Pintasan</h2>
<div class="siap-tiles">
  <a class="siap-tile" href="<?php echo site_url('setup/approval'); ?>">
    <span class="siap-tile-icon"><i class="fa fa-check-square-o"></i></span>
    <span><strong>Persetujuan Dokumen</strong><small>Setujui atau tolak dokumen yang menunggu</small></span>
  </a>
  <a class="siap-tile" href="<?php echo site_url('setup/search_document'); ?>">
    <span class="siap-tile-icon"><i class="fa fa-search"></i></span>
    <span><strong>Cari Dokumen</strong><small>Telusuri dokumen berdasarkan nomor transaksi</small></span>
  </a>
  <a class="siap-tile" href="<?php echo site_url('setup/detail_info_personal/' . $siap_user['iduser']); ?>">
    <span class="siap-tile-icon"><i class="fa fa-key"></i></span>
    <span><strong>Profil &amp; Password</strong><small>Lihat profil dan ganti password Anda</small></span>
  </a>
</div>
