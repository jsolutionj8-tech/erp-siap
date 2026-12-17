<?php
include(APPPATH . 'views/payroll/_daftar_gaya.php');
$e = function($v) { return htmlspecialchars(trim((string) $v), ENT_QUOTES, 'UTF-8'); };
$rp = function($v) { return number_format((float) $v, 0, ',', '.'); };
$f = $filter;
$jumlah = (int) $ringkas->jumlah;
$jml_hal = max(1, (int) ceil($jumlah / $per));
$dasar = site_url('payroll/kemandoran');
$tautan = function($ubah = array()) use ($f, $per, $halaman, $dasar) {
    $q = array_merge(array('gaji' => $f['gaji'] == '2' ? '' : $f['gaji'], 'pt' => $f['pt'], 'dept' => $f['dept'], 'cari' => $f['cari'],
        'urut' => $f['urut'], 'per' => $per == 20 ? '' : $per, 'hal' => $halaman), $ubah);
    if ($q['hal'] == 1) $q['hal'] = '';
    $q = array_filter($q, function($v) { return $v !== '' && $v !== null; });
    return $dasar . ($q ? '?' . http_build_query($q) : '');
};
$st_gaji = array('1' => 'Bulanan', '2' => 'Harian');
$gaji_baru = $f['gaji'] == '1' ? '1' : '2';
$ada_filter = $f['gaji'] != '2' || $f['pt'] || $f['dept'] || $f['cari'];
$awal = $jumlah ? ($halaman - 1) * $per + 1 : 0;
$akhir = min($jumlah, $halaman * $per);
$rata = $jumlah ? $ringkas->anggota / $jumlah : 0;
$inisial = function($nama) {
    $k = preg_split('/[\s.]+/', trim($nama), -1, PREG_SPLIT_NO_EMPTY);
    $s = '';
    foreach (array_slice($k, 0, 2) as $x) $s .= mb_substr($x, 0, 1);
    return $s !== '' ? mb_strtoupper($s) : '?';
};
?>
<style>
.daftar form.saring.km{grid-template-columns:1fr 1.6fr 1fr 1.8fr auto}
.daftar .orang{display:flex;align-items:center;gap:11px;min-width:200px}
.daftar .inisial{width:36px;height:36px;border-radius:50%;background:var(--hm);color:var(--h);font-weight:700;font-size:13px;display:flex;align-items:center;justify-content:center;flex:none}
.daftar .nama{font-weight:600}
.daftar .jml{display:inline-flex;align-items:center;gap:6px;font-weight:600}
.daftar .jml .batang{display:inline-block;width:60px;height:6px;border-radius:3px;background:#edf1ee;overflow:hidden}
.daftar .jml .batang i{display:block;height:100%;background:var(--h)}
.daftar .jml.nol{color:#b07a00}
.daftar .lencana.harian{background:var(--hm);color:var(--h)}
.daftar .lencana.bulanan{background:#e8f0fb;color:#2c5aa0}
.daftar .belum{color:#9aa6a0;font-style:italic}
.daftar .aksi{display:flex;gap:4px;justify-content:flex-end}
.daftar .ikon{width:32px;height:32px;display:inline-flex;align-items:center;justify-content:center;border:1px solid var(--g);border-radius:7px;color:var(--m);background:#fff;text-decoration:none}
.daftar .ikon:hover{border-color:var(--h);color:var(--h)}
.daftar .kepala .tombol-kepala{display:flex;gap:8px;flex-wrap:wrap}
.daftar .kepala .btn-default{border-radius:8px;padding:8px 14px}
.daftar .gaji-tab{display:inline-flex;border:1px solid var(--g);border-radius:8px;overflow:hidden;height:38px}
.daftar .gaji-tab a{display:flex;align-items:center;padding:0 14px;color:var(--t);text-decoration:none;border-right:1px solid var(--g);font-size:13px}
.daftar .gaji-tab a:last-child{border-right:0}
.daftar .gaji-tab a.aktif{background:var(--h);color:#fff;font-weight:600}
@media (max-width:1199px){.daftar form.saring.km{grid-template-columns:repeat(3,1fr)}.daftar form.saring.km .cari-kol{grid-column:span 2}}
@media (max-width:767px){
  .daftar form.saring.km{grid-template-columns:1fr}.daftar form.saring.km .cari-kol{grid-column:auto}
  .daftar td.k-aksi{display:block;padding-top:8px}.daftar .aksi{justify-content:flex-start}
  .daftar td.k-gaji{position:absolute;top:12px;right:14px;width:auto}
}
</style>

<div class="daftar">
    <div class="kepala">
        <p>Daftar mandor beserta anggota dan kerani panennya. Klik baris untuk melihat atau mengubah anggota.</p>
        <div class="tombol-kepala">
            <a href="<?php echo site_url('payroll/cetakKemandoran'); ?>" target="_blank" class="btn btn-default" title="Cetak seluruh kemandoran (PDF)"><i class="fa fa-print"></i> Cetak semua</a>
            <a href="<?php echo site_url('payroll/formKemandoran/' . $gaji_baru); ?>" class="btn btn-utama"><i class="fa fa-plus"></i> Tambah kemandoran</a>
        </div>
    </div>

    <div class="ringkas">
        <div class="kotak angka"><i class="fa fa-user"></i><div><small>Mandor</small><b><?php echo $rp($jumlah); ?></b></div></div>
        <div class="kotak angka"><i class="fa fa-users"></i><div><small>Total anggota</small><b><?php echo $rp($ringkas->anggota); ?></b></div></div>
        <div class="kotak angka"><i class="fa fa-bar-chart"></i><div><small>Rata-rata anggota / mandor</small><b><?php echo number_format($rata, 1, ',', '.'); ?></b></div></div>
        <div class="kotak angka <?php echo $ringkas->kosong ? 'oranye' : ''; ?>"><i class="fa fa-exclamation-circle"></i><div><small>Mandor tanpa anggota</small><b><?php echo $rp($ringkas->kosong); ?></b></div></div>
    </div>

    <form class="kotak saring km" method="get" action="<?php echo $dasar; ?>">
        <div>
            <label>Sistem gaji</label>
            <div class="gaji-tab">
                <?php foreach (array('2' => 'Harian', '1' => 'Bulanan', 'semua' => 'Semua') as $k => $v) { ?>
                    <a href="<?php echo $e($tautan(array('gaji' => $k == '2' ? '' : $k, 'hal' => 1))); ?>" class="<?php echo $f['gaji'] === (string) $k ? 'aktif' : ''; ?>"><?php echo $v; ?></a>
                <?php } ?>
            </div>
            <?php if ($f['gaji'] != '2') { ?><input type="hidden" name="gaji" value="<?php echo $e($f['gaji']); ?>"><?php } ?>
        </div>
        <div>
            <label for="f-pt">PT / Site</label>
            <select id="f-pt" name="pt" class="form-control otomatis">
                <option value="">Semua PT / Site</option>
                <?php foreach ($pilihan['pt'] as $p) { ?>
                    <option value="<?php echo $e($p->kode); ?>" <?php echo $p->kode == $f['pt'] ? 'selected' : ''; ?>><?php echo $e($p->kode) . ' · ' . $e($p->nama); ?></option>
                <?php } ?>
            </select>
        </div>
        <div>
            <label for="f-dept">Departemen</label>
            <select id="f-dept" name="dept" class="form-control otomatis">
                <option value="">Semua</option>
                <?php foreach ($pilihan['dept'] as $d) { ?>
                    <option value="<?php echo $e($d->kode); ?>" <?php echo $d->kode == $f['dept'] ? 'selected' : ''; ?>><?php echo $e(ucwords(strtolower($d->nama))); ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="cari-kol">
            <label for="f-cari">Cari</label>
            <div class="cari"><i class="fa fa-search"></i>
                <input id="f-cari" type="search" name="cari" class="form-control" placeholder="Mandor, NPK, afdeling atau kerani" value="<?php echo $e($f['cari']); ?>">
            </div>
        </div>
        <div class="tombol">
            <?php if ($f['urut']) { ?><input type="hidden" name="urut" value="<?php echo $e($f['urut']); ?>"><?php } ?>
            <?php if ($per != 20) { ?><input type="hidden" name="per" value="<?php echo $per; ?>"><?php } ?>
            <button type="submit" class="btn btn-utama"><i class="fa fa-filter"></i> Tampilkan</button>
            <?php if ($ada_filter) { ?><a href="<?php echo $dasar; ?>" class="btn btn-default" title="Kembali ke tampilan awal"><i class="fa fa-times"></i> Reset</a><?php } ?>
        </div>
    </form>

    <div class="kotak">
        <div class="alat">
            <div class="info">
                <?php if ($jumlah) { ?>Menampilkan <b><?php echo $rp($awal); ?>–<?php echo $rp($akhir); ?></b> dari <b><?php echo $rp($jumlah); ?></b> kemandoran<?php } else { ?>Tidak ada data<?php } ?>
            </div>
            <div>
                <label for="f-urut" style="display:inline;margin-right:4px">Urutkan</label>
                <select id="f-urut" class="form-control pindah">
                    <?php foreach (array('' => 'Terakhir diinput', 'nama' => 'Nama mandor (A–Z)', 'anggota' => 'Anggota terbanyak', 'pt' => 'PT / Site') as $k => $v) { ?>
                        <option value="<?php echo $e($tautan(array('urut' => $k, 'hal' => 1))); ?>" <?php echo $f['urut'] === $k ? 'selected' : ''; ?>><?php echo $v; ?></option>
                    <?php } ?>
                </select>
            </div>
        </div>

        <?php if ($results) {
            $maks = 1;
            foreach ($results as $r) $maks = max($maks, (int) $r->anggota);
        ?>
        <div class="table-responsive" style="border:0;margin:0">
            <table>
                <thead>
                    <tr>
                        <th>Mandor</th>
                        <th>PT / Site</th>
                        <th>Departemen / Afdeling</th>
                        <th>Kerani panen</th>
                        <th>Anggota</th>
                        <th>Gaji</th>
                        <th class="kanan">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($results as $r) {
                    $sg = $r->status_gaji == '1' ? '1' : '2';
                    $url = site_url('payroll/editFormKemandoran/' . rawurlencode($r->kode_pt) . '/' . rawurlencode($r->npk_mandor) . '/' . $sg);
                ?>
                    <tr data-url="<?php echo $e($url); ?>">
                        <td>
                            <div class="orang">
                                <span class="inisial"><?php echo $e($inisial($r->nama_mandor)); ?></span>
                                <div><span class="nama"><?php echo $e($r->nama_mandor); ?></span><span class="kecil">NPK <?php echo $e($r->npk_mandor); ?></span></div>
                            </div>
                        </td>
                        <td data-label="PT"><b><?php echo $e($r->kode_pt); ?></b><?php if ($r->nama_pt) { ?><span class="kecil"><?php echo $e($r->nama_pt); ?></span><?php } ?></td>
                        <td data-label="Departemen"><?php echo $r->nama_dept ? $e(ucwords(strtolower($r->nama_dept))) : '—'; ?><?php if ($r->ket_mandor && $r->ket_mandor != '-') { ?><span class="kecil"><?php echo $e($r->ket_mandor); ?></span><?php } ?></td>
                        <td data-label="Kerani"><?php if ($r->npk_kerani) { ?><?php echo $r->nama_kerani ? $e($r->nama_kerani) : '—'; ?><span class="kecil">NPK <?php echo $e($r->npk_kerani); ?></span><?php } else { ?><span class="belum">Belum diisi</span><?php } ?></td>
                        <td data-label="Anggota">
                            <span class="jml <?php echo $r->anggota ? '' : 'nol'; ?>" title="<?php echo (int) $r->anggota; ?> orang">
                                <?php echo (int) $r->anggota; ?>
                                <span class="batang"><i style="width:<?php echo round(100 * $r->anggota / $maks); ?>%"></i></span>
                            </span>
                        </td>
                        <td class="k-gaji"><span class="lencana <?php echo $sg == '1' ? 'bulanan' : 'harian'; ?>"><?php echo $st_gaji[$sg]; ?></span></td>
                        <td class="k-aksi">
                            <div class="aksi">
                                <a href="<?php echo $e($url); ?>" class="ikon" title="Lihat / ubah anggota"><i class="fa fa-pencil"></i></a>
                                <a href="<?php echo site_url('payroll/cetakKemandoran/' . rawurlencode($r->kode_pt) . '/' . rawurlencode($r->npk_mandor) . '/' . $sg); ?>" target="_blank" class="ikon" title="Cetak kemandoran ini (PDF)"><i class="fa fa-print"></i></a>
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
                    Tidak ada kemandoran yang cocok dengan filter ini.<br><a href="<?php echo $dasar; ?>">Hapus filter</a>
                <?php } else { ?>
                    Belum ada data kemandoran.<br><a href="<?php echo site_url('payroll/formKemandoran/2'); ?>">Tambah kemandoran pertama</a>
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
                    echo $n == $halaman ? '<li><span class="aktif">' . $n . '</span></li>' : $btn($n, $n, 'Halaman ' . $n);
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
    $('.daftar tbody tr[data-url]').on('click', function(ev) {
        if ($(ev.target).closest('a').length) return;
        if (ev.ctrlKey || ev.metaKey) window.open($(this).data('url')); else window.location = $(this).data('url');
    });
    $('.daftar select.pindah').on('change', function() { window.location = this.value; });
    // isian kosong tidak ikut ke alamat supaya tautannya rapi
    $('.daftar form.saring').on('submit', function() { $(this).find(':input[name]').filter(function() { return !this.value; }).prop('disabled', true); });
    $('.daftar select.otomatis').on('change', function() { $(this.form).trigger('submit'); });
});
</script>
