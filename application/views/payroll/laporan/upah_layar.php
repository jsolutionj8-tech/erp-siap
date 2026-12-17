<?php
/**
 * Daftar Upah (layar): rekap per karyawan dan per kemandoran.
 * Data: $baris, $kolom, $status, $filter, $pesan, $dari_bahk, $dicetak_oleh (lihat payroll->_laporan_upah).
 */
$h = function ($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); };
$json = function ($v) { return json_encode($v, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE); };

$kunciTeks = array('npk', 'nama', 'mandor', 'nama_mandor');
$nol = 0;
foreach ($kolom as $k => $d) { // kolom yang seluruhnya nol tidak perlu memakan tempat di layar
	if ($k == 'hk' || $k == 'jumlah' || count($baris) == 0) continue;
	if (count(array_filter(array_column($baris, $k))) == 0) {
		unset($kolom[$k]);
		$nol++;
	}
}
$data = array();
foreach ($baris as $b) {
	$r = array();
	foreach ($kunciTeks as $k) $r[] = $b[$k];
	foreach ($kolom as $k => $d) $r[] = round($b[$k], 2);
	$data[] = $r;
}
$def = array();
foreach ($kolom as $k => $d) $def[] = array('kunci' => $k, 'label' => $d[0], 'kelompok' => $d[1], 'desimal' => $d[2]);

// filter yang sama dikirim ulang untuk tombol PDF dan Excel
$ulang = '';
foreach ((array) $_POST as $n => $v) {
	if (in_array($n, array('aksi', 'tipe', 'export')) || is_array($v)) continue;
	$ulang .= '<input type="hidden" name="' . $h($n) . '" value="' . $h($v) . '">';
}
$tombol = function ($aksi, $export, $ikon, $teks, $kelas = '') use ($ulang) {
	return '<form method="post" target="_blank" action="' . site_url('payroll/cetak_report_upah') . '">' . $ulang
		. '<input type="hidden" name="export" value="' . $export . '"><button type="submit" name="aksi" value="' . $aksi . '" class="btn ' . $kelas . '"><i class="fa ' . $ikon . '"></i>' . $teks . '</button></form>';
};
$ada = count($baris) > 0;
?><!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Daftar Upah - ERP-SIAP</title>
<link rel="icon" href="<?php echo base_url(); ?>img/erp-siap-favicon.png">
<link href="<?php echo base_url(); ?>vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
<style>
:root{--hijau:#1f6b45;--tua:#154d31;--muda:#e7f3ec;--teks:#1f2a24;--redup:#5b6a62;--garis:#dfe6e2}
*{box-sizing:border-box}
body{margin:0;background:#f3f5f4;color:var(--teks);font:14px/1.45 "Segoe UI",Arial,sans-serif}
button,input,select{font:inherit;color:inherit}
:focus-visible{outline:2px solid var(--hijau);outline-offset:2px}
header{background:#fff;border-bottom:3px solid var(--hijau);padding:14px 24px;display:flex;align-items:center;gap:18px;flex-wrap:wrap}
header img{height:46px;width:auto}
header h1{font-size:20px;margin:0;color:var(--tua);font-weight:600}
header .sub{color:var(--redup);font-size:12.5px}
.aksi{margin-left:auto;display:flex;gap:8px;flex-wrap:wrap}
.btn{border:1px solid var(--garis);background:#fff;border-radius:6px;padding:7px 14px;cursor:pointer;min-height:36px}
.btn:hover{background:var(--muda);border-color:var(--hijau)}
.btn.utama{background:var(--hijau);border-color:var(--hijau);color:#fff}
.btn.utama:hover{background:var(--tua)}
.btn .fa{margin-right:6px}
main{padding:16px 24px 24px}
.filter{display:flex;flex-wrap:wrap;gap:6px;margin-bottom:14px;align-items:center;color:var(--redup);font-size:13px}
.filter span{background:#fff;border:1px solid var(--garis);border-radius:14px;padding:2px 11px;color:var(--teks)}
.ringkas{display:grid;grid-template-columns:repeat(auto-fit,minmax(165px,1fr));gap:12px;margin-bottom:14px}
.kartu{background:#fff;border:1px solid var(--garis);border-radius:8px;padding:12px 16px}
.kartu .j{color:var(--redup);font-size:12.5px}
.kartu .n{font-size:23px;font-weight:600;line-height:1.3;white-space:nowrap}
.kartu .k{font-size:12.5px;color:var(--redup)}
.kartu.akhir{background:var(--tua);border-color:var(--tua);color:#fff}
.kartu.akhir .j,.kartu.akhir .k{color:#cfe3d7}
.panel{background:#fff;border:1px solid var(--garis);border-radius:8px}
.alat{display:flex;gap:10px;align-items:center;flex-wrap:wrap;padding:12px 14px;border-bottom:1px solid var(--garis)}
.pilihan{display:flex;border:1px solid var(--garis);border-radius:6px;overflow:hidden}
.pilihan button{border:0;background:#fff;padding:7px 14px;min-height:34px;cursor:pointer}
.pilihan button[aria-pressed=true]{background:var(--hijau);color:#fff}
.cari{position:relative;flex:1 1 220px;max-width:340px}
.cari .fa{position:absolute;left:11px;top:11px;color:var(--redup)}
.cari input{width:100%;height:36px;padding:0 10px 0 32px;border:1px solid var(--garis);border-radius:6px}
.alat select{height:36px;border:1px solid var(--garis);border-radius:6px;background:#fff;padding:0 8px;max-width:280px}
.alat label{color:var(--redup);font-size:13px}
.kanan{margin-left:auto}
.gulung{overflow:auto;max-height:calc(100vh - 130px);min-height:160px}
table{border-collapse:separate;border-spacing:0;width:100%!important;font-size:13.5px}
thead tr.kel th{background:var(--tua);top:0;height:26px;padding:3px 10px;text-align:center;font-size:12px;cursor:default}
thead tr.kel+tr th{top:26px}
th{position:sticky;z-index:2;background:var(--hijau);color:#fff;font-weight:600;font-size:13px;text-align:left;padding:8px 22px 8px 10px;white-space:nowrap;cursor:pointer}
th.num{text-align:right}
th.sorting:after,th.sorting_asc:after,th.sorting_desc:after{font-family:FontAwesome;font-weight:400;position:absolute;right:8px;content:"\f0dc";opacity:.45}
th.sorting_asc:after{content:"\f0de";opacity:1}
th.sorting_desc:after{content:"\f0dd";opacity:1}
td{padding:7px 10px;border-bottom:1px solid #edf1ef;white-space:nowrap}
td.num{text-align:right;font-variant-numeric:tabular-nums}
td.jml{font-weight:600}
tbody tr:nth-child(even) td{background:#f8faf9}
tbody tr:hover td{background:var(--muda)}
tfoot td{position:sticky;bottom:0;background:var(--muda);font-weight:600;border-top:2px solid var(--hijau);border-bottom:0}
td.dataTables_empty{text-align:center;padding:36px;color:var(--redup)}
.nol{color:#8d9a93}
.kurang{color:#a32018}
a.mandor{color:var(--hijau);cursor:pointer;text-decoration:underline}
.bawah{display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;padding:10px 14px;color:var(--redup);font-size:13px}
.paginate_button{display:inline-block;min-width:32px;text-align:center;padding:5px 9px;border-radius:6px;cursor:pointer;color:var(--teks)}
.paginate_button:hover{background:var(--muda)}
.paginate_button.current{background:var(--hijau);color:#fff}
.paginate_button.disabled{opacity:.4;cursor:default}
.catatan{padding:8px 14px;color:var(--redup);font-size:12.5px;border-top:1px solid var(--garis)}
.nihil{text-align:center;padding:60px 20px}
.nihil .fa{font-size:38px;color:#a9bdb1}
.nihil h2{font-size:18px;margin:12px 0 4px}
.nihil p{color:var(--redup);margin:0}
[hidden]{display:none!important}
@media(max-width:700px){header,main{padding-left:14px;padding-right:14px}.aksi,.kanan{margin-left:0}}
</style>
</head>
<body>
<header>
	<img src="<?php echo base_url(); ?>img/erp-siap-logo.jpg" alt="ERP-SIAP">
	<div>
		<h1><?php echo $h(isset($judul) ? $judul : 'Daftar Upah'); ?></h1>
		<div class="sub">Dibuat <?php echo date('d/m/Y H:i'); ?> oleh <?php echo $h($dicetak_oleh); ?></div>
	</div>
<?php if ($ada) { ?>
	<div class="aksi">
		<?php
		if ($dari_bahk) {
			echo $tombol(13, 'pdf', 'fa-file-pdf-o', 'PDF Rekap', 'utama'), $tombol(13, 'excel', 'fa-file-excel-o', 'Excel');
		} else {
			echo $tombol(1, 'pdf', 'fa-file-pdf-o', 'PDF Rekap', 'utama'), $tombol(1, 'excel', 'fa-file-excel-o', 'Excel Rekap');
			if ($status != '1') echo $tombol(4, 'pdf', 'fa-list-alt', 'PDF Rincian'), $tombol(4, 'excel', 'fa-file-excel-o', 'Excel Rincian');
		}
		?>
	</div>
<?php } ?>
</header>
<main>
	<div class="filter">Filter:
<?php foreach ($filter as $label => $isi) { ?>
		<span><?php echo $h($label); ?>: <b><?php echo $h($isi); ?></b></span>
<?php } ?>
	</div>
<?php if (!$ada) { ?>
	<div class="panel nihil">
		<i class="fa <?php echo $pesan != '' ? 'fa-info-circle' : 'fa-search'; ?>"></i>
		<h2><?php echo $h($pesan != '' ? $pesan : 'Tidak ada data upah yang cocok'); ?></h2>
		<p><?php echo $pesan != '' ? 'Tutup tab ini, lengkapi filternya, lalu coba lagi.'
			: 'Laporan hanya memuat absensi yang sudah diposting. Periksa PT, tanggal, dan filter lain, lalu coba lagi.'; ?></p>
	</div>
<?php } else { ?>
	<section class="ringkas" aria-label="Ringkasan">
		<div class="kartu"><div class="j">Karyawan</div><div class="n" id="r-orang"></div><div class="k" id="r-mandor"></div></div>
		<div class="kartu"><div class="j">Total HK</div><div class="n" id="r-hk"></div><div class="k">hari kerja</div></div>
		<div class="kartu"><div class="j">Pendapatan</div><div class="n" id="r-dapat"></div><div class="k" id="r-dapat2"></div></div>
		<div class="kartu"><div class="j">Potongan</div><div class="n" id="r-potong"></div><div class="k" id="r-potong2"></div></div>
		<div class="kartu akhir"><div class="j">Jumlah diterima (Rp)</div><div class="n" id="r-jumlah"></div><div class="k" id="r-rata"></div></div>
	</section>
	<section class="panel">
		<div class="alat">
			<div class="pilihan" role="group" aria-label="Tampilan">
				<button type="button" data-tampil="orang" aria-pressed="true">Per karyawan</button>
				<button type="button" data-tampil="mandor" aria-pressed="false">Per kemandoran</button>
			</div>
			<div class="cari"><i class="fa fa-search"></i><input type="search" id="cari" placeholder="Cari nama, NPK, mandor..." aria-label="Cari"></div>
			<select id="saring" aria-label="Kemandoran"><option value="">Semua kemandoran</option></select>
			<label class="kanan">Tampilkan <select id="panjang"><option>25</option><option>50</option><option>100</option><option value="-1">Semua</option></select></label>
		</div>
		<div id="v-orang">
			<div class="gulung"><table id="tabel"></table></div>
			<div class="bawah" id="bawah"></div>
		</div>
		<div id="v-mandor" hidden><div class="gulung"><table id="tabel-mandor"></table></div></div>
		<?php if ($nol) { ?><div class="catatan"><?php echo $nol; ?> komponen yang seluruhnya nol tidak ditampilkan di layar; tetap ada di PDF dan Excel.</div><?php } ?>
	</section>
<?php } ?>
</main>
<?php if ($ada) { ?>
<script src="<?php echo base_url(); ?>js/jquery.min.js"></script>
<script src="<?php echo base_url(); ?>js/datatables/jquery.dataTables.min.js"></script>
<script>
$(function () {
	var DATA = <?php echo $json($data); ?>;
	var KOLOM = <?php echo $json($def); ?>;
	var TEKS = ['NPK', 'Nama', 'NPK Mandor', 'Mandor'], T = TEKS.length;

	function esc(s) { return String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;'); }
	function rb(n, d) {
		var s = Math.abs(n).toFixed(d || 0).split('.');
		s[0] = s[0].replace(/\B(?=(\d{3})+$)/g, '.');
		return (n < 0 && +Math.abs(n).toFixed(d || 0) !== 0 ? '-' : '') + s.join(',');
	}
	function sel(n, d) { return n === 0 ? '<span class="nol">0</span>' : n < 0 ? '<span class="kurang">' + rb(n, d) + '</span>' : rb(n, d); }

	// ---- kepala tabel: baris kelompok (Pendapatan / Potongan) di atas judul kolom ----
	function kepala(depan) {
		var kel = [], atas = '<th colspan="' + depan.length + '"></th>', bawah = '';
		$.each(depan, function (i, t) { bawah += '<th' + (t === 'Orang' ? ' class="num"' : '') + '>' + t + '</th>'; });
		$.each(KOLOM, function (i, k) {
			if (kel.length && kel[kel.length - 1][0] === k.kelompok) kel[kel.length - 1][1]++;
			else kel.push([k.kelompok, 1]);
			bawah += '<th class="num">' + esc(k.label) + '</th>';
		});
		$.each(kel, function (i, g) { atas += '<th colspan="' + g[1] + '">' + g[0] + '</th>'; });
		return '<thead><tr class="kel">' + atas + '</tr><tr>' + bawah + '</tr></thead>';
	}
	function kaki(id, isi, total) {
		var t = '<td>Total</td>' + isi;
		$.each(KOLOM, function (i, k) { t += '<td class="num">' + rb(total[i], k.desimal) + '</td>'; });
		$(id + ' tfoot').html('<tr>' + t + '</tr>');
	}

	$('#tabel').html(kepala(TEKS) + '<tbody></tbody><tfoot></tfoot>');
	var tabel = $('#tabel').DataTable({
		data: DATA,
		columns: $.map(TEKS, function () {
			return { render: function (v, tipe) { return tipe === 'display' ? (v === '' ? '<span class="nol">-</span>' : esc(v)) : tipe === 'sort' && v === '' ? '￿' : v; } };
		}).concat($.map(KOLOM, function (k) {
			return { className: 'num' + (k.kunci === 'jumlah' ? ' jml' : ''), searchable: false, orderSequence: ['desc', 'asc'],
				render: function (v, tipe) { return tipe === 'display' ? sel(v, k.desimal) : v; } };
		})),
		order: [[3, 'asc'], [1, 'asc']],
		deferRender: true, autoWidth: false, pageLength: 25, dom: 'tip',
		language: {
			info: 'Menampilkan _START_ - _END_ dari _TOTAL_ baris', infoEmpty: 'Tidak ada data', infoFiltered: '(disaring dari _MAX_)',
			zeroRecords: 'Tidak ada yang cocok dengan pencarian', thousands: '.', paginate: { previous: 'Sebelumnya', next: 'Berikutnya' }
		}
	});
	$('#bawah').append($('#tabel_info'), $('#tabel_paginate'));

	var daftar = {};
	$.each(DATA, function (i, r) { daftar[r[2]] = r[3]; });
	$.each(Object.keys(daftar).sort(function (a, b) { return daftar[a].localeCompare(daftar[b]); }), function (i, k) {
		$('<option>').val(k).text((daftar[k] || 'Tanpa nama') + ' (' + (k || '-') + ')').appendTo('#saring');
	});
	var saring = null; // null = semua kemandoran
	$.fn.dataTable.ext.search.push(function (s, d, i) { return saring === null || DATA[i][2] === saring; });

	// ---- ringkasan dan rekap per kemandoran mengikuti pencarian ----
	function hitung() {
		var total = $.map(KOLOM, function () { return 0; }), orang = {}, grup = {};
		tabel.rows({ search: 'applied' }).data().each(function (r) {
			orang[r[0]] = 1;
			var g = grup[r[2]] = grup[r[2]] || { nama: r[3], n: 0, t: $.map(KOLOM, function () { return 0; }) };
			g.n++;
			for (var i = 0; i < KOLOM.length; i++) { total[i] += r[T + i]; g.t[i] += r[T + i]; }
		});
		var n = Object.keys(orang).length, dapat = 0, potong = 0, isiD = [], isiP = [], jumlah = 0;
		$.each(KOLOM, function (i, k) {
			if (k.kelompok === 'Pendapatan') { dapat += total[i]; isiD.push([k.label, total[i]]); }
			if (k.kelompok === 'Potongan') { potong += total[i]; isiP.push([k.label, total[i]]); }
			if (k.kunci === 'jumlah') jumlah = total[i];
			if (k.kunci === 'hk') $('#r-hk').text(rb(total[i], 1));
		});
		function terbesar(a) {
			a = a.sort(function (x, y) { return y[1] - x[1]; })[0];
			return a && a[1] > 0 ? 'Terbesar: ' + a[0] + ' ' + rb(a[1]) : '';
		}
		$('#r-orang').text(rb(n));
		$('#r-mandor').text(rb(Object.keys(grup).length) + ' kemandoran');
		$('#r-dapat').text(rb(dapat));
		$('#r-dapat2').text(terbesar(isiD));
		$('#r-potong').text(rb(potong));
		$('#r-potong2').text(terbesar(isiP));
		$('#r-jumlah').text(rb(jumlah));
		$('#r-rata').text(n ? 'Rata-rata ' + rb(jumlah / n) + ' per orang' : '');
		kaki('#tabel', '<td colspan="3"></td>', total);

		var b = '';
		$.each(Object.keys(grup).sort(function (x, y) { return grup[x].nama.localeCompare(grup[y].nama); }), function (i, k) {
			var g = grup[k];
			b += '<tr><td>' + esc(k || '-') + '</td><td><a class="mandor" tabindex="0" role="button" data-npk="' + esc(k) + '">' + esc(g.nama || 'Tanpa nama') + '</a></td><td class="num">' + rb(g.n) + '</td>';
			$.each(KOLOM, function (j, d) { b += '<td class="num' + (d.kunci === 'jumlah' ? ' jml' : '') + '">' + sel(Math.round(g.t[j] * 100) / 100, d.desimal) + '</td>'; });
			b += '</tr>';
		});
		$('#tabel-mandor').html(kepala(['NPK Mandor', 'Mandor', 'Orang']) + '<tbody>' + b + '</tbody><tfoot></tfoot>');
		kaki('#tabel-mandor', '<td></td><td class="num">' + rb(tabel.rows({ search: 'applied' }).count()) + '</td>', total);
	}
	tabel.on('search.dt', function () { setTimeout(hitung, 0); });
	hitung();

	function tampil(v) {
		$('#v-orang').prop('hidden', v !== 'orang');
		$('#v-mandor').prop('hidden', v !== 'mandor');
		$('#panjang').parent().prop('hidden', v !== 'orang');
		$('[data-tampil]').each(function () { $(this).attr('aria-pressed', $(this).data('tampil') === v); });
	}
	$('[data-tampil]').on('click', function () { tampil($(this).data('tampil')); });
	$('#tabel-mandor').on('click keydown', 'a.mandor', function (e) {
		if (e.type === 'keydown' && e.which !== 13) return;
		$('#saring').val($(this).attr('data-npk')).trigger('change');
		tampil('orang');
	});
	var jeda;
	$('#cari').on('input', function () {
		var v = this.value;
		clearTimeout(jeda);
		jeda = setTimeout(function () { tabel.search(v).draw(); }, 250);
	});
	$('#saring').on('change', function () { saring = this.selectedIndex === 0 ? null : this.value; tabel.draw(); });
	$('#panjang').on('change', function () { tabel.page.len(+this.value).draw(); });
	tabel.on('page.dt', function () { $('.gulung').scrollTop(0); });
});
</script>
<?php } ?>
</body>
</html>
