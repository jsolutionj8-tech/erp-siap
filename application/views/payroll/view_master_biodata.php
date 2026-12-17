<?php
/**
 * Laporan Master Biodata (layar).
 * Data: $kolom, $result, $filter, $pilih_field, $dicetak_oleh (lihat payroll->_laporan_master_biodata).
 */
$h = function ($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); };
$json = function ($v) { return json_encode($v, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE); };

$baris = array();
foreach ($result as $r) {
	$baris[] = array_map('trim', array_values($r));
}
$def = array();
foreach ($kolom as $kunci => $k) {
	$def[] = array('kunci' => $kunci, 'label' => $k[0], 'kelompok' => $k[1]);
}
$awal = array('npk', 'nama', 'status_biodata', 'nama_pt', 'nama_departemen', 'nama_jabatan', 'jenis_kelamin', 'status_karyawan', 'tgl_masuk', 'hp', 'status_aktif');

// filter yang sama dikirim ulang untuk tombol Cetak PDF
$ulang = '';
foreach ((array) $_POST as $n => $v) {
	if ($n == 'aksi' || is_array($v)) continue;
	$ulang .= '<input type="hidden" name="' . $h($n) . '" value="' . $h($v) . '">';
}
?><!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Laporan Master Biodata - ERP-SIAP</title>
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
.kartu .n{font-size:24px;font-weight:600;line-height:1.3}
.kartu .k{font-size:12.5px;color:var(--redup)}
.panel{background:#fff;border:1px solid var(--garis);border-radius:8px}
.alat{display:flex;gap:10px;align-items:center;flex-wrap:wrap;padding:12px 14px;border-bottom:1px solid var(--garis);position:relative}
.cari{position:relative;flex:1 1 260px;max-width:420px}
.cari .fa{position:absolute;left:11px;top:11px;color:var(--redup)}
.cari input{width:100%;height:36px;padding:0 10px 0 32px;border:1px solid var(--garis);border-radius:6px}
.alat select{height:36px;border:1px solid var(--garis);border-radius:6px;background:#fff;padding:0 8px}
.alat label{color:var(--redup);font-size:13px}
.kanan{margin-left:auto}
.pilih{display:none;position:absolute;right:14px;top:54px;z-index:20;background:#fff;border:1px solid var(--garis);border-radius:8px;box-shadow:0 10px 28px rgba(21,77,49,.18);width:min(820px,calc(100vw - 76px));max-height:62vh;overflow:auto;padding:14px 18px}
.pilih.buka{display:block}
.pilih .atas{display:flex;gap:8px;margin-bottom:10px;flex-wrap:wrap}
.pilih .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(175px,1fr));gap:16px}
.pilih h2{font-size:13px;margin:0 0 6px;color:var(--tua)}
.pilih .grid label{display:flex;gap:7px;align-items:center;padding:2px 0;color:var(--teks);cursor:pointer}
.gulung{overflow:auto;max-height:calc(100vh - 130px);min-height:200px}
table{border-collapse:separate;border-spacing:0;width:100%!important}
th{position:sticky;top:0;z-index:2;background:var(--hijau);color:#fff;font-weight:600;font-size:13px;text-align:left;padding:9px 26px 9px 12px;white-space:nowrap;cursor:pointer}
th.sorting:after,th.sorting_asc:after,th.sorting_desc:after{font-family:FontAwesome;font-weight:400;position:absolute;right:10px;content:"\f0dc";opacity:.45}
th.sorting_asc:after{content:"\f0de";opacity:1}
th.sorting_desc:after{content:"\f0dd";opacity:1}
td{padding:7px 12px;border-bottom:1px solid #edf1ef;white-space:nowrap;max-width:340px;overflow:hidden;text-overflow:ellipsis}
tbody tr:nth-child(even) td{background:#f8faf9}
tbody tr:hover td{background:var(--muda)}
td.num{text-align:right;font-variant-numeric:tabular-nums}
td.dataTables_empty{text-align:center;padding:36px;color:var(--redup)}
.tanda{display:inline-block;border-radius:10px;padding:1px 9px;font-size:12.5px;background:var(--muda);color:var(--tua)}
.tanda.keluar{background:#fdecea;color:#a32018}
.tanda.petani{background:#fdf3d7;color:#775400}
.kosong{color:#a3aea8}
.bawah{display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;padding:10px 14px;color:var(--redup);font-size:13px}
.paginate_button{display:inline-block;min-width:32px;text-align:center;padding:5px 9px;border-radius:6px;cursor:pointer;color:var(--teks)}
.paginate_button:hover{background:var(--muda)}
.paginate_button.current{background:var(--hijau);color:#fff}
.paginate_button.disabled{opacity:.4;cursor:default}
.nihil{text-align:center;padding:60px 20px}
.nihil .fa{font-size:38px;color:#a9bdb1}
.nihil h2{font-size:18px;margin:12px 0 4px}
.nihil p{color:var(--redup);margin:0}
@media(max-width:700px){header,main{padding-left:14px;padding-right:14px}.aksi{margin-left:0}}
</style>
</head>
<body>
<header>
	<img src="<?php echo base_url(); ?>img/erp-siap-logo.jpg" alt="ERP-SIAP">
	<div>
		<h1>Laporan Master Biodata</h1>
		<div class="sub">Dibuat <?php echo date('d/m/Y H:i'); ?> oleh <?php echo $h($dicetak_oleh); ?></div>
	</div>
<?php if (count($baris) > 0) { ?>
	<div class="aksi">
		<button type="button" class="btn utama" id="b-excel"><i class="fa fa-file-excel-o"></i>Excel</button>
		<button type="button" class="btn" id="b-print"><i class="fa fa-print"></i>Cetak tabel</button>
		<form method="post" target="_blank" action="<?php echo site_url('payroll/laporanBiodata'); ?>"><?php echo $ulang; ?>
			<button type="submit" name="aksi" value="1" class="btn"><i class="fa fa-file-pdf-o"></i>Daftar PDF</button>
		</form>
	</div>
<?php } ?>
</header>
<main>
	<div class="filter">Filter:
<?php if (count($filter) == 0) { ?>
		<span>Semua data sesuai hak akses PT</span>
<?php } else { foreach ($filter as $label => $isi) { ?>
		<span><?php echo $h($label); ?>: <b><?php echo $h($isi); ?></b></span>
<?php } } ?>
	</div>
<?php if (count($baris) == 0) { ?>
	<div class="panel nihil">
		<i class="fa fa-search"></i>
		<h2>Tidak ada biodata yang cocok</h2>
		<p>Tutup tab ini, ubah atau kosongkan sebagian filter, lalu tekan Review lagi.</p>
	</div>
<?php } else { ?>
	<section class="ringkas" aria-label="Ringkasan">
		<div class="kartu"><div class="j">Jumlah orang</div><div class="n" id="r-total"></div><div class="k" id="r-biodata"></div></div>
		<div class="kartu"><div class="j">Masih aktif</div><div class="n" id="r-aktif"></div><div class="k" id="r-keluar"></div></div>
		<div class="kartu"><div class="j">Laki-laki</div><div class="n" id="r-l"></div><div class="k" id="r-p"></div></div>
		<div class="kartu"><div class="j">Status karyawan terbanyak</div><div class="n" id="r-st"></div><div class="k" id="r-st2"></div></div>
	</section>
	<section class="panel">
		<div class="alat">
			<div class="cari"><i class="fa fa-search"></i><input type="search" id="cari" placeholder="Cari nama, NPK, KTP, jabatan..." aria-label="Cari"></div>
			<label>Tampilkan <select id="panjang"><option>25</option><option>50</option><option>100</option><option value="-1">Semua</option></select></label>
			<button type="button" class="btn kanan" id="b-kolom" aria-expanded="false" aria-controls="pilih"><i class="fa fa-columns"></i>Pilih kolom (<span id="jml-kolom"></span>)</button>
			<div class="pilih" id="pilih">
				<div class="atas">
					<button type="button" class="btn" data-set="awal">Kolom utama</button>
					<button type="button" class="btn" data-set="semua">Semua kolom</button>
				</div>
				<div class="grid" id="daftar-kolom"></div>
			</div>
		</div>
		<div class="gulung"><table id="tabel"></table></div>
		<div class="bawah" id="bawah"></div>
	</section>
<?php } ?>
</main>
<?php if (count($baris) > 0) { ?>
<script src="<?php echo base_url(); ?>js/jquery.min.js"></script>
<script src="<?php echo base_url(); ?>js/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo base_url(); ?>js/datatables/button/dataTables.buttons.min.js"></script>
<script src="<?php echo base_url(); ?>js/datatables/button/jszip.min.js"></script>
<script src="<?php echo base_url(); ?>js/datatables/button/buttons.html5.min.js"></script>
<script src="<?php echo base_url(); ?>js/datatables/button/buttons.print.min.js"></script>
<script>
$(function () {
	var DATA = <?php echo $json($baris); ?>;
	var KOLOM = <?php echo $json($def); ?>;
	var AWAL = <?php echo $json($awal); ?>;
	var DIPILIH = <?php echo $json($pilih_field); ?>;   // dari "Pilih Field" di halaman filter
	var FILTER = <?php echo $json(implode('  |  ', array_map(function ($a, $b) { return $a . ': ' . $b; }, array_keys($filter), $filter))); ?>;
	var SIMPAN = 'siap.laporanBiodata.kolom';
	var ANGKA = ['umur_tahun', 'umur_bulan', 'lama_kerja_tahun', 'lama_kerja_bulan'];
	var idx = {};
	$.each(KOLOM, function (i, k) { idx[k.kunci] = i; });

	function esc(s) { return String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;'); }
	function rb(n) { return String(n).replace(/\B(?=(\d{3})+$)/g, '.'); }

	var tampil = DIPILIH;
	if (!tampil.length) {
		try { tampil = JSON.parse(localStorage.getItem(SIMPAN)) || []; } catch (e) { tampil = []; }
		tampil = $.grep(tampil, function (k) { return k in idx; });
		if (!tampil.length) tampil = AWAL;
	}

	function render(kunci) {
		return function (v, tipe) {
			if (tipe === 'sort' || tipe === 'type') {
				var t = /^(\d\d)\/(\d\d)\/(\d{4})$/.exec(v);
				if (t) return t[3] + t[2] + t[1];
				return ANGKA.indexOf(kunci) >= 0 ? (v === '' ? -1 : +v) : (v === '' ? '\uffff' : v.toLowerCase());   // kosong di urutan akhir
			}
			if (tipe !== 'display') return v;
			if (v === '') return '<span class="kosong">-</span>';
			if (kunci === 'status_aktif') return '<span class="tanda' + (v === 'Keluar' ? ' keluar' : '') + '">' + esc(v) + '</span>';
			if (kunci === 'status_biodata') return '<span class="tanda' + (v === 'Petani' ? ' petani' : '') + '">' + esc(v) + '</span>';
			return v.length > 40 ? '<span title="' + esc(v) + '">' + esc(v) + '</span>' : esc(v);
		};
	}

	var tabel = $('#tabel').DataTable({
		data: DATA,
		columns: $.map(KOLOM, function (k) {
			return { title: k.label, visible: tampil.indexOf(k.kunci) >= 0, render: render(k.kunci), className: ANGKA.indexOf(k.kunci) >= 0 ? 'num' : '' };
		}),
		order: [[idx.nama, 'asc']],
		deferRender: true,
		autoWidth: false,
		pageLength: 25,
		dom: 'tip',
		language: {
			info: 'Menampilkan _START_ - _END_ dari _TOTAL_ orang',
			infoEmpty: 'Tidak ada data', infoFiltered: '(disaring dari _MAX_)',
			zeroRecords: 'Tidak ada yang cocok dengan pencarian',
			thousands: '.', paginate: { previous: 'Sebelumnya', next: 'Berikutnya' }
		}
	});
	$('#bawah').append($('#tabel_info'), $('#tabel_paginate'));

	// ---- ringkasan mengikuti hasil pencarian ----
	function ringkas() {
		var n = 0, aktif = 0, l = 0, p = 0, petani = 0, st = {};
		tabel.rows({ search: 'applied' }).data().each(function (r) {
			n++;
			if (r[idx.status_aktif] === 'Aktif') aktif++;
			if (r[idx.status_biodata] === 'Petani') petani++;
			var jk = r[idx.jenis_kelamin].charAt(0).toUpperCase();
			if (jk === 'L') l++; else if (jk === 'P') p++;
			var s = r[idx.status_karyawan] || 'Belum diisi';
			st[s] = (st[s] || 0) + 1;
		});
		var urut = Object.keys(st).sort(function (a, b) { return st[b] - st[a]; });
		$('#r-total').text(rb(n));
		$('#r-biodata').text('Karyawan ' + rb(n - petani) + ', petani ' + rb(petani));
		$('#r-aktif').text(rb(aktif));
		$('#r-keluar').text('Sudah keluar ' + rb(n - aktif));
		$('#r-l').text(rb(l));
		$('#r-p').text('Perempuan ' + rb(p) + (n - l - p ? ', belum diisi ' + rb(n - l - p) : ''));
		$('#r-st').text(urut.length ? urut[0] + ' ' + rb(st[urut[0]]) : '-');
		$('#r-st2').text($.map(urut.slice(1), function (s) { return s + ' ' + rb(st[s]); }).join(', '));
	}
	tabel.on('search.dt', function () { setTimeout(ringkas, 0); });
	ringkas();

	var jeda;
	$('#cari').on('input', function () {
		var v = this.value;
		clearTimeout(jeda);
		jeda = setTimeout(function () { tabel.search(v).draw(); }, 250);
	});
	$('#panjang').on('change', function () { tabel.page.len(+this.value).draw(); });
	tabel.on('page.dt', function () { $('.gulung').scrollTop(0); });

	// ---- pilih kolom ----
	var grup = {};
	$.each(KOLOM, function (i, k) {
		if (!grup[k.kelompok]) grup[k.kelompok] = $('<div>').append($('<h2>').text(k.kelompok)).appendTo('#daftar-kolom');
		grup[k.kelompok].append($('<label>').append($('<input type="checkbox">').val(k.kunci), $('<span>').text(k.label)));
	});
	function centang() {
		$('#daftar-kolom input').each(function () { this.checked = tampil.indexOf(this.value) >= 0; });
		$('#jml-kolom').text(tampil.length + ' dari ' + KOLOM.length);
	}
	function terapkan(baru) {
		if (!baru.length) { centang(); return; }   // minimal satu kolom
		tampil = baru;
		$.each(KOLOM, function (i, k) { tabel.column(i).visible(tampil.indexOf(k.kunci) >= 0, false); });
		try { localStorage.setItem(SIMPAN, JSON.stringify(tampil)); } catch (e) {}
		centang();
	}
	centang();
	$('#daftar-kolom').on('change', 'input', function () {
		terapkan($('#daftar-kolom input:checked').map(function () { return this.value; }).get());
	});
	$('[data-set]').on('click', function () {
		terapkan($(this).data('set') === 'awal' ? AWAL.slice() : $.map(KOLOM, function (k) { return k.kunci; }));
	});
	function panel(buka) { $('#pilih').toggleClass('buka', buka); $('#b-kolom').attr('aria-expanded', buka); }
	$('#b-kolom').on('click', function () { panel(!$('#pilih').hasClass('buka')); });
	$(document).on('mousedown', function (e) { if (!$(e.target).closest('#pilih,#b-kolom').length) panel(false); })
		.on('keydown', function (e) { if (e.which === 27) panel(false); });

	// ---- ekspor: kolom yang tampil, baris hasil pencarian ----
	new $.fn.dataTable.Buttons(tabel, { buttons: [
		{
			extend: 'excelHtml5', title: 'Laporan Master Biodata', messageTop: FILTER || null,
			filename: 'laporan_master_biodata_<?php echo date('Ymd_Hi'); ?>',
			exportOptions: {
				columns: ':visible', orthogonal: 'export', stripHtml: false, decodeEntities: false,
				// \x01 membuat KTP/NPK/rekening ditulis sebagai teks; karakter itu dibuang sendiri oleh Buttons
				format: { body: function (v, r, c) {
					var i = tabel.columns(':visible').indexes()[c];
					return ANGKA.indexOf(KOLOM[i].kunci) < 0 && /^-?[\d.]+$/.test(v) ? '\x01' + v : v;
				} }
			}
		},
		{
			extend: 'print', title: 'Laporan Master Biodata', messageTop: esc(FILTER),
			exportOptions: { columns: ':visible', orthogonal: 'display', stripHtml: true, decodeEntities: false },
			customize: function (w) {
				$(w.document.head).append('<style>@page{size:A4 landscape;margin:10mm}body{font:8pt "Segoe UI",Arial,sans-serif;color:#1f2a24;background:#fff}'
					+ 'h1{font-size:15pt;color:#154d31;margin:0 0 4px}table{border-collapse:collapse;width:100%;margin-top:8px}thead{display:table-header-group}tr{page-break-inside:avoid}'
					+ 'th{position:static;background:#1f6b45!important;color:#fff;font-size:8pt;padding:4px 6px;-webkit-print-color-adjust:exact;print-color-adjust:exact}'
					+ 'td{font-size:7.5pt;white-space:normal;max-width:none;padding:3px 6px;border-bottom:1px solid #dfe6e2}</style>');
				$(w.document.body).prepend('<img src="<?php echo base_url(); ?>img/erp-siap-logo.jpg" style="height:42px;float:right">');
			}
		}
	] });
	$('#b-excel').on('click', function () { tabel.button(0).trigger(); });
	$('#b-print').on('click', function () { tabel.button(1).trigger(); });
});
</script>
<?php } ?>
</body>
</html>
