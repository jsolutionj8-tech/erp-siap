<script type="text/javascript" src="<?php echo base_url();?>js/biodata.js?v=2"></script>
<script type="text/javascript" src="<?php echo base_url();?>js/popup_payroll.js"></script>
<?php
include(APPPATH . 'views/payroll/_daftar_gaya.php');
$e = function($v) { return htmlspecialchars(trim((string) $v), ENT_QUOTES, 'UTF-8'); };
$rp = function($v) { return number_format((float) $v, 0, ',', '.'); };
$f = $filter;
$jumlah = (int) $ringkas->jumlah;
$jml_hal = max(1, (int) ceil($jumlah / $per));
$dasar = site_url('payroll/biodata');
$tautan = function($ubah = array()) use ($f, $per, $halaman, $dasar) {
    $q = array_merge(array('pt' => $f['pt'], 'jenis' => $f['jenis'], 'gaji' => $f['gaji'], 'status' => $f['status'],
        'aktif' => $f['aktif'] == 'aktif' ? '' : $f['aktif'], 'cari' => $f['cari'], 'urut' => $f['urut'],
        'per' => $per == 20 ? '' : $per, 'hal' => $halaman), $ubah);
    if ($q['hal'] == 1) $q['hal'] = '';
    $q = array_filter($q, function($v) { return $v !== '' && $v !== null; });
    return $dasar . ($q ? '?' . http_build_query($q) : '');
};
$st_kary = array('1' => 'Kontrak', '2' => 'Tetap', '3' => 'KHT', '4' => 'KHL', '5' => 'Acting');
$st_gaji = array('1' => 'Bulanan', '2' => 'Harian');
$ada_filter = $f['pt'] || $f['jenis'] || $f['gaji'] || $f['status'] || $f['aktif'] != 'aktif' || $f['cari'];
$awal = $jumlah ? ($halaman - 1) * $per + 1 : 0;
$akhir = min($jumlah, $halaman * $per);
$inisial = function($nama) {
    $k = preg_split('/[\s.]+/', trim($nama), -1, PREG_SPLIT_NO_EMPTY);
    $s = '';
    foreach (array_slice($k, 0, 2) as $x) $s .= mb_substr($x, 0, 1);
    return $s !== '' ? mb_strtoupper($s) : '?';
};
?>
<style>
.daftar form.saring.bio{grid-template-columns:1.5fr 1fr 1fr 1fr 1fr 1.6fr auto}
.daftar .orang{display:flex;align-items:center;gap:11px;min-width:200px}
.daftar .inisial{width:36px;height:36px;border-radius:50%;background:var(--hm);color:var(--h);font-weight:700;font-size:13px;display:flex;align-items:center;justify-content:center;flex:none;letter-spacing:.02em}
.daftar .inisial.p{background:#fdf3dc;color:#9a6a00}
.daftar .inisial.x{background:#eef0f2;color:#7b858f}
.daftar .nama{font-weight:600}
.daftar td[data-label="Status"]{white-space:nowrap}
.daftar .lencana.petani{background:#fdf3dc;color:#9a6a00}
.daftar .lencana.karyawan{background:var(--hm);color:var(--h)}
.daftar .lencana.keluar{background:#fbe9e7;color:#b3382c}
.daftar .aksi{display:flex;gap:4px;justify-content:flex-end}
.daftar .ikon{width:32px;height:32px;display:inline-flex;align-items:center;justify-content:center;border:1px solid var(--g);border-radius:7px;color:var(--m);background:#fff;text-decoration:none}
.daftar .ikon:hover{border-color:var(--h);color:var(--h)}
.daftar .ikon.hapus:hover{border-color:#d9534f;color:#c0392b;background:#fdf1f0}
.daftar .tab-aktif{display:inline-flex;border:1px solid var(--g);border-radius:8px;overflow:hidden;margin-right:8px}
.daftar .tab-aktif a{padding:5px 12px;font-size:13px;color:var(--t);text-decoration:none;border-right:1px solid var(--g)}
.daftar .tab-aktif a:last-child{border-right:0}
.daftar .tab-aktif a.aktif{background:var(--h);color:#fff;font-weight:600}
@media (max-width:1199px){.daftar form.saring.bio{grid-template-columns:repeat(3,1fr)}.daftar form.saring.bio .cari-kol{grid-column:span 2}.daftar form.saring.bio .tombol{grid-column:span 1}}
@media (max-width:767px){
  .daftar form.saring.bio{grid-template-columns:1fr 1fr}.daftar form.saring.bio .cari-kol,.daftar form.saring.bio .tombol{grid-column:1/-1}
  .daftar td.k-aksi{display:block;padding-top:8px}.daftar .aksi{justify-content:flex-start}
  .daftar td.k-jenis{position:absolute;top:12px;right:14px;width:auto}
}
</style>

<?php include("formBio.php"); ?>

<div class="daftar">
    <div class="kepala">
        <p>Data karyawan dan petani. Klik nama untuk melihat atau mengubah biodatanya.</p>
        <button class="btn btn-utama" data-toggle="modal" data-target="#myModal" id="tambah" title="Tambah biodata baru"><i class="fa fa-user-plus"></i> Tambah biodata</button>
    </div>

    <div class="ringkas">
        <div class="kotak angka"><i class="fa fa-users"></i><div><small>Ditampilkan</small><b><?php echo $rp($jumlah); ?></b></div></div>
        <div class="kotak angka"><i class="fa fa-check-circle"></i><div><small>Masih aktif</small><b><?php echo $rp($ringkas->aktif); ?></b></div></div>
        <div class="kotak angka"><i class="fa fa-briefcase"></i><div><small>Karyawan</small><b><?php echo $rp($ringkas->karyawan); ?></b></div></div>
        <div class="kotak angka oranye"><i class="fa fa-leaf"></i><div><small>Petani</small><b><?php echo $rp($ringkas->petani); ?></b></div></div>
    </div>

    <form class="kotak saring bio" method="get" action="<?php echo $dasar; ?>">
        <div class="pt-kol">
            <label for="f-pt">PT / Site</label>
            <select id="f-pt" name="pt" class="form-control otomatis">
                <option value="">Semua PT / Site</option>
                <?php foreach ($daftar_pt as $p) { if ($p->kode_pt === '') continue; ?>
                    <option value="<?php echo $e($p->kode_pt); ?>" <?php echo $p->kode_pt == $f['pt'] ? 'selected' : ''; ?>><?php echo $e($p->kode_pt) . ($p->nama_pt ? ' · ' . $e($p->nama_pt) : ''); ?></option>
                <?php } ?>
            </select>
        </div>
        <div>
            <label for="f-jenis">Status biodata</label>
            <select id="f-jenis" name="jenis" class="form-control otomatis">
                <option value="">Semua</option>
                <option value="KARYAWAN" <?php echo $f['jenis'] == 'KARYAWAN' ? 'selected' : ''; ?>>Karyawan</option>
                <option value="PETANI" <?php echo $f['jenis'] == 'PETANI' ? 'selected' : ''; ?>>Petani</option>
            </select>
        </div>
        <div>
            <label for="f-status">Status karyawan</label>
            <select id="f-status" name="status" class="form-control otomatis">
                <option value="">Semua</option>
                <?php foreach ($st_kary as $k => $v) { ?><option value="<?php echo $k; ?>" <?php echo $f['status'] === (string) $k ? 'selected' : ''; ?>><?php echo $v; ?></option><?php } ?>
            </select>
        </div>
        <div>
            <label for="f-gaji">Sistem gaji</label>
            <select id="f-gaji" name="gaji" class="form-control otomatis">
                <option value="">Semua</option>
                <?php foreach ($st_gaji as $k => $v) { ?><option value="<?php echo $k; ?>" <?php echo $f['gaji'] === (string) $k ? 'selected' : ''; ?>><?php echo $v; ?></option><?php } ?>
            </select>
        </div>
        <div>
            <label for="f-aktif">Keaktifan</label>
            <select id="f-aktif" name="aktif" class="form-control otomatis">
                <option value="" <?php echo $f['aktif'] == 'aktif' ? 'selected' : ''; ?>>Masih aktif</option>
                <option value="keluar" <?php echo $f['aktif'] == 'keluar' ? 'selected' : ''; ?>>Sudah keluar</option>
                <option value="semua" <?php echo $f['aktif'] == 'semua' ? 'selected' : ''; ?>>Semua</option>
            </select>
        </div>
        <div class="cari-kol">
            <label for="f-cari">Cari</label>
            <div class="cari"><i class="fa fa-search"></i>
                <input id="f-cari" type="search" name="cari" class="form-control search" placeholder="Nama, NPK atau No. KTP" value="<?php echo $e($f['cari']); ?>">
            </div>
        </div>
        <div class="tombol">
            <?php if ($f['urut']) { ?><input type="hidden" name="urut" value="<?php echo $e($f['urut']); ?>"><?php } ?>
            <?php if ($per != 20) { ?><input type="hidden" name="per" value="<?php echo $per; ?>"><?php } ?>
            <button type="submit" class="btn btn-utama" id="search"><i class="fa fa-filter"></i> Tampilkan</button>
            <?php if ($ada_filter) { ?><a href="<?php echo $dasar; ?>" class="btn btn-default" title="Kembali ke tampilan awal"><i class="fa fa-times"></i> Reset</a><?php } ?>
        </div>
    </form>

    <div class="kotak">
        <div class="alat">
            <div class="info">
                <?php if ($jumlah) { ?>Menampilkan <b><?php echo $rp($awal); ?>–<?php echo $rp($akhir); ?></b> dari <b><?php echo $rp($jumlah); ?></b> orang<?php } else { ?>Tidak ada data<?php } ?>
            </div>
            <div>
                <label for="f-urut" style="display:inline;margin-right:4px">Urutkan</label>
                <select id="f-urut" class="form-control pindah">
                    <?php foreach (array('' => 'Terakhir diinput', 'nama' => 'Nama (A–Z)', 'npk' => 'NPK', 'masuk' => 'Tanggal masuk terbaru') as $k => $v) { ?>
                        <option value="<?php echo $e($tautan(array('urut' => $k, 'hal' => 1))); ?>" <?php echo $f['urut'] === $k ? 'selected' : ''; ?>><?php echo $v; ?></option>
                    <?php } ?>
                </select>
            </div>
        </div>

        <?php if ($results) { ?>
        <div class="table-responsive" style="border:0;margin:0">
            <table>
                <thead>
                    <tr>
                        <th>Nama / NPK</th>
                        <th>Jabatan</th>
                        <th>PT / Site</th>
                        <th>Status</th>
                        <th>Tgl masuk</th>
                        <th>Biodata</th>
                        <th class="kanan">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($results as $r) {
                    $petani = $r->status_biodata == 'PETANI';
                    $url_ubah = site_url('payroll/detail_info_bio') . '/' . rawurlencode($r->no_npk) . '/' . rawurlencode($r->kode_pt);
                    $st = array();
                    if (isset($st_kary[trim($r->status_karyawan)])) $st[] = $st_kary[trim($r->status_karyawan)];
                    if (isset($st_gaji[trim($r->status_gaji)])) $st[] = $st_gaji[trim($r->status_gaji)];
                ?>
                    <tr class="baris-bio">
                        <td>
                            <div class="orang">
                                <span class="inisial <?php echo $r->keluar == 't' ? 'x' : ($petani ? 'p' : ''); ?>"><?php echo $e($inisial($r->nama)); ?></span>
                                <div><span class="nama"><?php echo $e($r->nama); ?></span><span class="kecil">NPK <?php echo $e($r->no_npk); ?><?php echo $r->hp ? ' · ' . $e($r->hp) : ''; ?></span></div>
                            </div>
                        </td>
                        <td data-label="Jabatan"><?php echo $r->nama_jabatan ? $e($r->nama_jabatan) : '—'; ?></td>
                        <td data-label="PT"><b><?php echo $e($r->kode_pt); ?></b><?php if ($r->nama_pt) { ?><span class="kecil"><?php echo $e($r->nama_pt); ?></span><?php } ?></td>
                        <td data-label="Status">
                            <?php echo $st ? $e(implode(' · ', $st)) : '—'; ?>
                            <?php if ($r->keluar == 't') { ?><span class="kecil"><span class="lencana keluar" title="Tanggal keluar <?php echo $e($r->tgl_keluar); ?>">Keluar <?php echo $e($r->tgl_keluar); ?></span></span><?php } ?>
                        </td>
                        <td data-label="Masuk"><?php echo $r->tgl_masuk ? $e($r->tgl_masuk) : '—'; ?></td>
                        <td class="k-jenis"><span class="lencana <?php echo $petani ? 'petani' : 'karyawan'; ?>"><?php echo $petani ? 'Petani' : 'Karyawan'; ?></span></td>
                        <td class="k-aksi">
                            <div class="aksi">
                                <a href="#" name="<?php echo $e($url_ubah); ?>" class="editBio ikon" title="Lihat / ubah biodata"><i class="fa fa-pencil"></i></a>
                                <a href="<?php echo site_url('payroll/cetak') . '/' . rawurlencode($r->no_npk) . '/' . rawurlencode($r->kode_pt); ?>" target="_blank" class="ikon" title="Cetak biodata (PDF)"><i class="fa fa-print"></i></a>
                                <a href="<?php echo site_url('payroll/delete_bio') . '/' . rawurlencode($r->no_npk) . '/' . rawurlencode($r->kode_pt); ?>" class="ikon hapus" data-nama="<?php echo $e($r->nama); ?>" title="Hapus biodata"><i class="fa fa-trash-o"></i></a>
                            </div>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
        <?php } else { ?>
            <div class="kosong">
                <i class="fa fa-users"></i>
                <?php if ($ada_filter) { ?>
                    Tidak ada biodata yang cocok dengan filter ini.<br><a href="<?php echo $dasar; ?>">Hapus filter</a>
                <?php } else { ?>
                    Belum ada data biodata.
                <?php } ?>
            </div>
        <?php } ?>

        <?php if ($jumlah) { ?>
        <div class="bawah">
            <div>
                <label for="f-per" style="display:inline;margin-right:4px">Baris per halaman</label>
                <select id="f-per" class="form-control pindah" style="height:32px;width:auto;display:inline-block;padding:4px 8px">
                    <?php foreach (array(10, 20, 50, 100) as $n) { ?>
                        <option value="<?php echo $e($tautan(array('per' => $n == 20 ? '' : $n, 'hal' => 1))); ?>" <?php echo $n == $per ? 'selected' : ''; ?>><?php echo $n; ?></option>
                    <?php } ?>
                </select>
            </div>
            <?php if ($jml_hal > 1) { ?>
            <ul class="halaman">
                <?php
                $btn = function($n, $isi, $judul) use ($tautan, $halaman, $jml_hal, $e) {
                    if ($n < 1 || $n > $jml_hal || $n == $halaman) return '<li><span class="mati" title="' . $judul . '">' . $isi . '</span></li>';
                    return '<li><a href="' . $e($tautan(array('hal' => $n))) . '" title="' . $judul . '">' . $isi . '</a></li>';
                };
                echo $btn($halaman - 1, '<i class="fa fa-angle-left"></i>', 'Sebelumnya');
                $tampil = array_unique(array_filter(array(1, $halaman - 2, $halaman - 1, $halaman, $halaman + 1, $halaman + 2, $jml_hal), function($n) use ($jml_hal) { return $n >= 1 && $n <= $jml_hal; }));
                sort($tampil);
                $lalu = 0;
                foreach ($tampil as $n) {
                    if ($n - $lalu > 1) echo '<li><span class="titik">…</span></li>';
                    echo $n == $halaman ? '<li><span class="aktif">' . number_format($n, 0, ',', '.') . '</span></li>' : $btn($n, number_format($n, 0, ',', '.'), 'Halaman ' . $n);
                    $lalu = $n;
                }
                echo $btn($halaman + 1, '<i class="fa fa-angle-right"></i>', 'Berikutnya');
                ?>
            </ul>
            <?php } ?>
        </div>
        <?php } ?>
    </div>
</div>

<script>
$(function() {
    // klik di baris (selain tombol) membuka form biodata
    $('.daftar tr.baris-bio').on('click', function(ev) {
        if ($(ev.target).closest('a,button').length) return;
        $(this).find('.editBio').trigger('click');
    });
    $('.daftar a.ikon.hapus').on('click', function() {
        return confirm('Hapus biodata ' + $(this).data('nama') + '?\nData yang dihapus tidak bisa dikembalikan.');
    });
    $('.daftar select.pindah').on('change', function() { window.location = this.value; });
    // isian kosong tidak ikut ke alamat supaya tautannya rapi
    $('.daftar form.saring').on('submit', function() { $(this).find(':input[name]').filter(function() { return !this.value; }).prop('disabled', true); });
    $('.daftar select.otomatis').on('change', function() { $(this.form).trigger('submit'); });
});
</script>
