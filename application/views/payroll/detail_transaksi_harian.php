<?php
$e = function($v) { return htmlspecialchars(trim((string) $v), ENT_QUOTES, 'UTF-8'); };
$rp = function($v) { return number_format((float) $v, 0, ',', '.'); };
$f = $filter;
$jumlah = (int) $ringkas->jumlah;
$jml_hal = max(1, (int) ceil($jumlah / $per));
$dasar = site_url('payroll/detail_transaksi_harian');
$tautan = function($ubah = array()) use ($f, $per, $halaman, $dasar) {
    $q = array_merge(array('pt' => $f['pt'], 'dari' => $f['dari'], 'sampai' => $f['sampai'], 'status' => $f['status'],
        'cari' => $f['cari'], 'urut' => $f['urut'] == 'input' ? '' : $f['urut'], 'per' => $per == 20 ? '' : $per, 'hal' => $halaman), $ubah);
    if ($q['hal'] == 1) $q['hal'] = '';
    $q = array_filter($q, function($v) { return $v !== '' && $v !== null; });
    return $dasar . ($q ? '?' . http_build_query($q) : '');
};
$status = array(
    '1' => array('Draft', 'draft', 'Belum disimpan lengkap, masih bisa diubah'),
    '2' => array('Tersimpan', 'simpan', 'Sudah disimpan'),
    '3' => array('Terkunci', 'kunci', 'Terkunci otomatis karena melewati batas hari ubah'),
);
$hari = array(1 => 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min');
$ada_filter = $f['pt'] || $f['dari'] || $f['sampai'] || $f['status'] || $f['cari'];
$awal = $jumlah ? ($halaman - 1) * $per + 1 : 0;
$akhir = min($jumlah, $halaman * $per);
?>
<?php include(APPPATH . 'views/payroll/_daftar_gaya.php'); ?>

<div class="daftar">
    <div class="kepala">
        <p>Daftar absensi dan aktivitas harian per mandor. Klik baris untuk membuka atau mengubahnya.</p>
        <a href="<?php echo site_url('payroll/trans_harian_karyawan'); ?>" class="btn btn-utama"><i class="fa fa-plus"></i> Transaksi baru</a>
    </div>

    <div class="ringkas">
        <div class="kotak angka"><i class="fa fa-file-text-o"></i><div><small>Jumlah transaksi</small><b><?php echo $rp($jumlah); ?></b></div></div>
        <div class="kotak angka"><i class="fa fa-users"></i><div><small>Mandor</small><b><?php echo $rp($ringkas->mandor); ?></b></div></div>
        <div class="kotak angka"><i class="fa fa-money"></i><div><small>Total upah (Rp)</small><b><?php echo $rp($ringkas->total); ?></b></div></div>
        <div class="kotak angka <?php echo $ringkas->draft ? 'oranye' : ''; ?>"><i class="fa fa-pencil"></i><div><small>Masih draft</small><b><?php echo $rp($ringkas->draft); ?></b></div></div>
    </div>

    <form class="kotak saring" method="get" action="<?php echo $dasar; ?>">
        <div class="pt-kol">
            <label for="f-pt">PT / Site</label>
            <select id="f-pt" name="pt" class="form-control">
                <option value="">Semua PT / Site</option>
                <?php foreach ($daftar_pt as $p) { ?>
                    <option value="<?php echo $e($p->kode_pt); ?>" <?php echo trim($p->kode_pt) == $f['pt'] ? 'selected' : ''; ?>><?php echo $e($p->kode_pt) . ($p->nama_pt ? ' · ' . $e($p->nama_pt) : ''); ?></option>
                <?php } ?>
            </select>
        </div>
        <div>
            <label for="f-dari">Dari tanggal</label>
            <input id="f-dari" type="date" name="dari" class="form-control" value="<?php echo $e($f['dari']); ?>">
        </div>
        <div>
            <label for="f-sampai">Sampai tanggal</label>
            <input id="f-sampai" type="date" name="sampai" class="form-control" value="<?php echo $e($f['sampai']); ?>">
        </div>
        <div>
            <label for="f-status">Status</label>
            <select id="f-status" name="status" class="form-control">
                <option value="">Semua status</option>
                <?php foreach ($status as $k => $s) { ?>
                    <option value="<?php echo $k; ?>" <?php echo $f['status'] === (string) $k ? 'selected' : ''; ?>><?php echo $s[0]; ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="cari-kol">
            <label for="f-cari">Cari mandor</label>
            <div class="cari"><i class="fa fa-search"></i>
                <input id="f-cari" type="search" name="cari" class="form-control" placeholder="Nama atau NPK mandor" value="<?php echo $e($f['cari']); ?>">
            </div>
        </div>
        <div class="tombol">
            <?php if ($f['urut'] != 'input') { ?><input type="hidden" name="urut" value="<?php echo $e($f['urut']); ?>"><?php } ?>
            <?php if ($per != 20) { ?><input type="hidden" name="per" value="<?php echo $per; ?>"><?php } ?>
            <button type="submit" class="btn btn-utama"><i class="fa fa-filter"></i> Tampilkan</button>
            <?php if ($ada_filter) { ?><a href="<?php echo $dasar; ?>" class="btn btn-default" title="Hapus semua filter"><i class="fa fa-times"></i> Reset</a><?php } ?>
        </div>
        <div class="cepat">
            Periode cepat:
            <?php
            $kini = new DateTime();
            $cepat = array(
                'Hari ini'    => array($kini->format('Y-m-d'), $kini->format('Y-m-d')),
                '7 hari'      => array((clone $kini)->modify('-6 day')->format('Y-m-d'), $kini->format('Y-m-d')),
                'Bulan ini'   => array($kini->format('Y-m-01'), $kini->format('Y-m-t')),
                'Bulan lalu'  => array((clone $kini)->modify('first day of last month')->format('Y-m-d'), (clone $kini)->modify('last day of last month')->format('Y-m-d')),
            );
            foreach ($cepat as $nama => $r) {
                $aktif = $f['dari'] == $r[0] && $f['sampai'] == $r[1];
                echo '<a class="' . ($aktif ? 'aktif' : '') . '" href="' . $e($tautan(array('dari' => $r[0], 'sampai' => $r[1], 'hal' => 1))) . '">' . $nama . '</a>';
            }
            if ($f['dari'] || $f['sampai']) echo '<a href="' . $e($tautan(array('dari' => '', 'sampai' => '', 'hal' => 1))) . '">Semua tanggal</a>';
            ?>
        </div>
    </form>

    <div class="kotak">
        <div class="alat">
            <div class="info">
                <?php if ($jumlah) { ?>Menampilkan <b><?php echo $rp($awal); ?>–<?php echo $rp($akhir); ?></b> dari <b><?php echo $rp($jumlah); ?></b> transaksi<?php } else { ?>Tidak ada transaksi<?php } ?>
            </div>
            <div>
                <label for="f-urut" style="display:inline;margin-right:4px">Urutkan</label>
                <select id="f-urut" class="form-control pindah">
                    <option value="<?php echo $e($tautan(array('urut' => '', 'hal' => 1))); ?>">Terakhir diinput</option>
                    <option value="<?php echo $e($tautan(array('urut' => 'tanggal', 'hal' => 1))); ?>" <?php echo $f['urut'] == 'tanggal' ? 'selected' : ''; ?>>Tanggal transaksi</option>
                </select>
            </div>
        </div>

        <?php if ($results) { ?>
        <div class="table-responsive" style="border:0;margin:0">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>PT / Site</th>
                        <th>Mandor</th>
                        <th>Departemen</th>
                        <th class="tengah">Anggota</th>
                        <th class="kanan">Total upah (Rp)</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($results as $r) {
                    $url = site_url('payroll/edit_harian_karyawan/' . rawurlencode(trim($r->kode_pt)) . '/' . rawurlencode(trim($r->npk_mandor)) . '/' . str_replace('/', '_', $r->tgl));
                    $s = isset($status[$r->flag]) ? $status[$r->flag] : array('Lainnya', 'kunci', '');
                ?>
                    <tr data-url="<?php echo $e($url); ?>">
                        <td><span class="tgl"><?php echo $e($r->tgl); ?></span><span class="kecil"><?php echo isset($hari[$r->hari]) ? $hari[$r->hari] : ''; ?> · input <?php echo $e($r->diinput); ?></span></td>
                        <td><b><?php echo $e($r->kode_pt); ?></b><?php if ($r->nama_pt) { ?><span class="kecil"><?php echo $e($r->nama_pt); ?></span><?php } ?></td>
                        <td><?php echo $r->nama_mandor ? $e($r->nama_mandor) : '<i class="kecil" style="display:inline">tanpa nama</i>'; ?><span class="kecil">NPK <?php echo $e($r->npk_mandor); ?></span></td>
                        <td data-label="Departemen"><?php echo $r->nama_dept ? $e($r->nama_dept) : '—'; ?></td>
                        <td class="tengah k-anggota" data-label="Anggota"><?php echo (int) $r->anggota; ?></td>
                        <td class="kanan k-total" data-label="Total"><span class="uang"><?php echo $rp($r->total); ?></span></td>
                        <td class="k-status"><span class="lencana <?php echo $s[1]; ?>" title="<?php echo $s[2]; ?>"><?php echo $s[0]; ?></span></td>
                        <td class="kanan k-aksi"><a class="buka" href="<?php echo $e($url); ?>"><?php echo $r->flag == '1' ? '<i class="fa fa-pencil"></i> Lanjutkan' : '<i class="fa fa-eye"></i> Buka'; ?></a></td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
        <?php } else { ?>
            <div class="kosong">
                <i class="fa fa-inbox"></i>
                <?php if ($ada_filter) { ?>
                    Tidak ada transaksi yang cocok dengan filter ini.<br><a href="<?php echo $dasar; ?>">Hapus filter</a>
                <?php } else { ?>
                    Belum ada transaksi aktivitas harian.<br><a href="<?php echo site_url('payroll/trans_harian_karyawan'); ?>">Buat transaksi pertama</a>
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
    $('.daftar tbody tr[data-url]').on('click', function(ev) {
        if ($(ev.target).closest('a').length) return;
        if (ev.ctrlKey || ev.metaKey) window.open($(this).data('url')); else window.location = $(this).data('url');
    });
    $('.daftar select.pindah').on('change', function() { window.location = this.value; });
    // isian kosong tidak ikut ke alamat supaya tautannya rapi
    $('.daftar form.saring').on('submit', function() { $(this).find(':input[name]').filter(function() { return !this.value; }).prop('disabled', true); });
    $('.daftar #f-pt, .daftar #f-status').on('change', function() { $(this.form).trigger('submit'); });
});
</script>
