<?php
/**
 * BKM Traksi & Aktivitas Kendaraan
 *  - Header      -> payroll.bkmhdr
 *  - Tab Upah    -> payroll.bkmupahdtl     (many)
 *  - Tab Kendaraan -> payroll.bkmvehicledtl (many)
 * Semua disimpan sekaligus dalam satu nomor BKM (controller payroll/bkm_save).
 */
$today = date('Y-m-d');
$first = date('Y-m-01');
?>
<style>
  .bkm-toolbar { display: flex; flex-wrap: wrap; gap: 10px; align-items: flex-end; }
  .bkm-toolbar .form-group { margin: 0; min-width: 150px; flex: 1 1 150px; }
  .bkm-toolbar .bkm-pt { flex: 2 1 240px; }
  .bkm-toolbar .bkm-actions { flex: 0 0 auto; display: flex; gap: 8px; }
  .bkm-badge { display: inline-block; padding: 2px 10px; border-radius: 999px; font-size: 12px; font-weight: 600; }
  .bkm-badge.draft { background: #fff4dc; color: #8a5a00; }
  .bkm-badge.posted { background: #e2f4ea; color: #1b6b43; }
  .bkm-badge.new { background: #e8eefc; color: #2a4aa0; }
  .bkm-list td, .bkm-list th { white-space: nowrap; }
  .bkm-list tr.bkm-row { cursor: pointer; }
  .bkm-empty { text-align: center; color: #64736b; padding: 24px !important; }
  .bkm-editor { display: none; }
  .bkm-head-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 12px 16px; }
  .bkm-head-grid .form-group { margin: 0; }
  .bkm-hint { display: block; font-size: 12px; color: #64736b; min-height: 16px; margin-top: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  .bkm-tabs { margin-top: 18px; }
  .bkm-tabs .nav-tabs > li > a { font-weight: 600; }
  .bkm-tabs .badge { background: #1f6b45; margin-left: 4px; }
  .bkm-detail { min-width: 1250px; }
  .bkm-detail td { padding: 4px !important; vertical-align: top !important; }
  .bkm-detail .form-control { height: 32px; padding: 4px 8px; font-size: 13px; }
  .bkm-detail .w-xs { width: 62px; } .bkm-detail .w-sm { width: 90px; } .bkm-detail .w-md { width: 130px; } .bkm-detail .w-lg { width: 180px; }
  .bkm-detail tfoot td { font-weight: 700; background: #f3f7f5; }
  .bkm-detail .bkm-no { color: #64736b; text-align: center; padding-top: 10px !important; width: 36px; }
  .bkm-detail-tools { display: flex; flex-wrap: wrap; gap: 8px; margin: 10px 0; }
  .bkm-footer { position: sticky; bottom: 0; z-index: 5; display: flex; flex-wrap: wrap; gap: 8px; justify-content: space-between; align-items: center;
                background: #fff; border-top: 1px solid #dfe6e2; padding: 12px 16px; margin: 16px -16px -16px; border-radius: 0 0 10px 10px; }
  .bkm-footer .bkm-meta { font-size: 12px; color: #64736b; }
  .bkm-errors { display: none; }
  .bkm-errors ul { margin: 6px 0 0; padding-left: 18px; }
  .bkm-readonly .bkm-detail input, .bkm-readonly .bkm-detail select, .bkm-readonly .bkm-head-grid input, .bkm-readonly .bkm-head-grid select { pointer-events: none; background: #f2f5f3; }
  @media (max-width: 767px) {
    .bkm-footer { margin: 16px -12px -12px; padding: 10px 12px; }
    .bkm-footer .btn { flex: 1 1 auto; }
    .bkm-toolbar .bkm-actions { width: 100%; }
    .bkm-toolbar .bkm-actions .btn { flex: 1; }
  }
</style>

<!-- ====================== DAFTAR BKM ====================== -->
<div class="panel panel-default" id="bkm-list-panel">
  <div class="panel-heading"><i class="fa fa-list"></i> Daftar BKM Traksi</div>
  <div class="panel-body">
    <div class="bkm-toolbar">
      <div class="form-group bkm-pt">
        <label for="f-pt">PT / Site</label>
        <select id="f-pt" class="form-control">
          <?php foreach ($pts as $p) { ?>
            <option value="<?php echo e($p->kode); ?>"><?php echo e($p->kode . ' — ' . $p->nama); ?></option>
          <?php } ?>
        </select>
      </div>
      <div class="form-group">
        <label for="f-tgl1">Dari tanggal</label>
        <input type="date" id="f-tgl1" class="form-control" value="<?php echo $first; ?>">
      </div>
      <div class="form-group">
        <label for="f-tgl2">Sampai tanggal</label>
        <input type="date" id="f-tgl2" class="form-control" value="<?php echo $today; ?>">
      </div>
      <div class="form-group">
        <label for="f-q">Cari</label>
        <input type="search" id="f-q" class="form-control" placeholder="No. BKM, mandor, kendaraan">
      </div>
      <div class="bkm-actions">
        <button type="button" class="btn btn-default" id="btn-cari"><i class="fa fa-search"></i> Tampilkan</button>
        <button type="button" class="btn btn-primary" id="btn-baru"><i class="fa fa-plus"></i> BKM Baru</button>
      </div>
    </div>

    <div style="margin-top:14px">
      <table class="table table-hover bkm-list">
        <thead>
          <tr><th>No. BKM</th><th>Tanggal</th><th>Bagian</th><th>Kemandoran</th><th>Kendaraan</th>
              <th class="text-right">Karyawan</th><th class="text-right">Total HK</th><th class="text-right">Aktivitas Kend.</th><th>Status</th><th></th></tr>
        </thead>
        <tbody id="bkm-list-body"><tr><td colspan="10" class="bkm-empty">Pilih PT dan periode, lalu klik <strong>Tampilkan</strong>.</td></tr></tbody>
      </table>
    </div>
  </div>
</div>

<!-- ====================== EDITOR BKM ====================== -->
<div class="panel panel-default bkm-editor" id="bkm-editor">
  <div class="panel-heading" style="display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap">
    <span><i class="fa fa-file-text-o"></i> <span id="ed-title">BKM Baru</span> <span id="ed-status" class="bkm-badge new">Baru</span></span>
    <button type="button" class="btn btn-default btn-sm" id="btn-tutup"><i class="fa fa-arrow-left"></i> Kembali ke daftar</button>
  </div>
  <div class="panel-body">
    <div class="alert alert-danger bkm-errors" id="ed-errors" role="alert"><strong>Data belum bisa disimpan:</strong><ul></ul></div>

    <!-- Header (payroll.bkmhdr) -->
    <div class="bkm-head-grid">
      <div class="form-group">
        <label>No. BKM</label>
        <input type="text" id="h-bkmno" class="form-control" readonly placeholder="Otomatis saat disimpan">
      </div>
      <div class="form-group">
        <label for="h-pt">PT / Site <span class="text-danger">*</span></label>
        <select id="h-pt" class="form-control">
          <?php foreach ($pts as $p) { ?>
            <option value="<?php echo e($p->kode); ?>"><?php echo e($p->kode . ' — ' . $p->nama); ?></option>
          <?php } ?>
        </select>
      </div>
      <div class="form-group">
        <label for="h-date">Tanggal BKM <span class="text-danger">*</span></label>
        <input type="date" id="h-date" class="form-control" value="<?php echo $today; ?>">
      </div>
      <div class="form-group">
        <label for="h-section">Bagian (Section)</label>
        <select id="h-section" class="form-control">
          <option value="">— pilih —</option>
          <?php foreach ($sections as $s) { ?>
            <option value="<?php echo e($s->kode); ?>" <?php echo $s->kode === '2' ? 'selected' : ''; ?>><?php echo e($s->kode . ' — ' . $s->nama); ?></option>
          <?php } ?>
        </select>
      </div>
      <div class="form-group">
        <label for="h-gang">Kemandoran (Gang)</label>
        <input type="text" id="h-gang" class="form-control" data-lookup="gang" placeholder="Ketik NPK / nama mandor" autocomplete="off">
        <span class="bkm-hint" data-hint="h-gang"></span>
      </div>
      <div class="form-group">
        <label for="h-supervisi">Pengawas / Asisten</label>
        <input type="text" id="h-supervisi" class="form-control" data-lookup="employee" placeholder="Ketik NPK / nama" autocomplete="off">
        <span class="bkm-hint" data-hint="h-supervisi"></span>
      </div>
      <div class="form-group">
        <label for="h-vehicle">Kendaraan Utama</label>
        <input type="text" id="h-vehicle" class="form-control" data-lookup="vehicle" placeholder="Kode aset / no. polisi" autocomplete="off">
        <span class="bkm-hint" data-hint="h-vehicle"></span>
      </div>
    </div>

    <!-- Detail -->
    <div class="bkm-tabs">
      <ul class="nav nav-tabs" role="tablist">
        <li class="active"><a href="#tab-upah" data-toggle="tab"><i class="fa fa-users"></i> Upah Karyawan <span class="badge" id="cnt-upah">0</span></a></li>
        <li><a href="#tab-kend" data-toggle="tab"><i class="fa fa-truck"></i> Aktivitas Kendaraan <span class="badge" id="cnt-kend">0</span></a></li>
      </ul>
      <div class="tab-content">
        <!-- ---------- Upah karyawan (payroll.bkmupahdtl) ---------- -->
        <div class="tab-pane active" id="tab-upah">
          <div class="bkm-detail-tools">
            <button type="button" class="btn btn-default btn-sm bkm-edit-only" id="btn-add-upah"><i class="fa fa-plus"></i> Tambah karyawan</button>
            <button type="button" class="btn btn-default btn-sm bkm-edit-only" id="btn-load-gang"><i class="fa fa-users"></i> Muat anggota kemandoran</button>
          </div>
          <table class="table table-bordered bkm-detail" id="tbl-upah">
            <thead><tr>
              <th>#</th><th>Karyawan *</th><th>Absen</th><th>Aktivitas</th><th>Lokasi/Blok</th><th>HK</th><th>Hasil</th><th>Satuan</th>
              <th>Charge Unit</th><th>Masuk</th><th>Keluar</th><th>Kode Tunj.</th><th>Nilai Tunj.</th><th>Keterangan</th><th></th>
            </tr></thead>
            <tbody></tbody>
            <tfoot><tr><td colspan="5" class="text-right">Total</td><td id="sum-hk">0</td><td id="sum-out">0</td><td colspan="5"></td><td id="sum-tunj">0</td><td colspan="2"></td></tr></tfoot>
          </table>
        </div>
        <!-- ---------- Aktivitas kendaraan (payroll.bkmvehicledtl) ---------- -->
        <div class="tab-pane" id="tab-kend">
          <div class="bkm-detail-tools">
            <button type="button" class="btn btn-default btn-sm bkm-edit-only" id="btn-add-kend"><i class="fa fa-plus"></i> Tambah aktivitas kendaraan</button>
          </div>
          <table class="table table-bordered bkm-detail" id="tbl-kend">
            <thead><tr>
              <th>#</th><th>Kendaraan *</th><th>Pengemudi</th><th>Helper</th><th>Aktivitas</th><th>Lokasi/Blok</th><th>Kategori</th>
              <th>Jam (mulai-selesai)</th><th>Lama (jam)</th><th>Trip</th><th>Hasil</th><th>Satuan</th><th>Charge Unit</th><th>Keterangan</th><th></th>
            </tr></thead>
            <tbody></tbody>
            <tfoot><tr><td colspan="8" class="text-right">Total</td><td id="sum-hours">0</td><td id="sum-trip">0</td><td id="sum-kout">0</td><td colspan="4"></td></tr></tfoot>
          </table>
        </div>
      </div>
    </div>

    <div class="bkm-footer">
      <span class="bkm-meta" id="ed-meta"></span>
      <span style="display:flex;gap:8px;flex-wrap:wrap">
        <button type="button" class="btn btn-danger bkm-edit-only" id="btn-hapus" style="display:none"><i class="fa fa-trash"></i> Hapus</button>
        <button type="button" class="btn btn-default" id="btn-posting" style="display:none"><i class="fa fa-lock"></i> Posting</button>
        <button type="button" class="btn btn-default" id="btn-unposting" style="display:none"><i class="fa fa-unlock"></i> Batal Posting</button>
        <button type="button" class="btn btn-primary bkm-edit-only" id="btn-simpan"><i class="fa fa-save"></i> Simpan BKM</button>
      </span>
    </div>
  </div>
</div>

<!-- sumber saran autocomplete -->
<datalist id="dl-employee"></datalist><datalist id="dl-activity"></datalist><datalist id="dl-block"></datalist>
<datalist id="dl-vehicle"></datalist><datalist id="dl-gang"></datalist>

<script>
(function ($) {
  'use strict';
  var URL = {
    list:   '<?php echo site_url("payroll/bkm_list"); ?>',
    get:    '<?php echo site_url("payroll/bkm_get"); ?>',
    save:   '<?php echo site_url("payroll/bkm_save"); ?>',
    del:    '<?php echo site_url("payroll/bkm_delete"); ?>',
    post:   '<?php echo site_url("payroll/bkm_posting"); ?>',
    lookup: '<?php echo site_url("payroll/bkm_lookup"); ?>',
    gang:   '<?php echo site_url("payroll/bkm_gang_members"); ?>'
  };
  var IS_ADMIN = <?php echo $is_admin_bkm ? 'true' : 'false'; ?>;
  var ABSEN = <?php echo json_encode(array_map(function ($a) { return array($a->kode, $a->nama); }, $attendances)); ?>;
  var KATEGORI = ['TBS', 'MATERIAL', 'PUPUK', 'KARYAWAN', 'BIBIT', 'AIR', 'BBM', 'LAINNYA'];

  var state = { bkmno: '', posted: false, dirty: false };
  var names = {};   // cache "type|kode" -> nama
  var units = {};   // cache kode aktivitas -> satuan

  // ---------- util ----------
  function isoToDmy(iso) { var p = (iso || '').split('-'); return p.length === 3 ? p[2] + '/' + p[1] + '/' + p[0] : ''; }
  function dmyToIso(d) { var p = (d || '').split('/'); return p.length === 3 ? p[2] + '-' + p[1] + '-' + p[0] : ''; }
  function num(v) { var n = parseFloat(String(v).replace(',', '.')); return isNaN(n) ? 0 : n; }
  function fmt(n) { return (Math.round(n * 100) / 100).toLocaleString('id-ID'); }
  function pt() { return $('#h-pt').val(); }
  function opt(val, label, sel) { return $('<option>').val(val).text(label).prop('selected', sel); }
  function showErrors(list) {
    var $b = $('#ed-errors'), $ul = $b.find('ul').empty();
    if (!list || !list.length) { $b.hide(); return; }
    $.each(list, function (i, m) { $ul.append($('<li>').text(m)); });
    $b.show(); $('html,body').animate({ scrollTop: $b.offset().top - 80 }, 200);
  }
  function setDirty(v) { state.dirty = v; }
  window.addEventListener('beforeunload', function (e) { if (state.dirty) { e.preventDefault(); e.returnValue = ''; } });

  // ---------- lookup / autocomplete (datalist) ----------
  var timers = {};
  function lookup(type, q, cb) {
    $.getJSON(URL.lookup, { type: type, kode_pt: pt(), q: q || '' }, function (res) {
      var $dl = $('#dl-' + type).empty();
      $.each(res.data || [], function (i, r) {
        names[type + '|' + r.kode] = r.nama;
        if (r.satuan !== undefined) units[r.kode] = r.satuan;
        $dl.append($('<option>').val(r.kode).text(r.nama));
      });
      if (cb) cb();
    });
  }
  function hintFor($inp) {
    var type = $inp.data('lookup'), v = $.trim($inp.val());
    var label = v ? (names[type + '|' + v] || '') : '';
    var $h = $inp.siblings('.bkm-hint');
    if (!$h.length) $h = $('[data-hint="' + $inp.attr('id') + '"]');
    $h.text(label).attr('title', label);
    if (type === 'activity' && v && units[v] !== undefined) {
      var $unit = $inp.closest('tr').find('[name=unit]');
      if (!$unit.val()) $unit.val(units[v]);
    }
  }
  $(document).on('focus input', '[data-lookup]', function () {
    var $i = $(this), type = $i.data('lookup');
    $i.attr('list', 'dl-' + type);
    clearTimeout(timers[type]);
    timers[type] = setTimeout(function () { lookup(type, $i.val(), function () { hintFor($i); }); }, 250);
  });
  $(document).on('change blur', '[data-lookup]', function () { hintFor($(this)); });

  // ---------- baris detail ----------
  function cell($el) { return $('<td>').append($el); }
  function input(name, cls, attrs) { return $('<input type="text" class="form-control">').attr('name', name).addClass(cls || '').attr(attrs || {}); }
  function lookupInput(name, type, cls, ph) {
    return $('<div>').append(input(name, cls, { 'data-lookup': type, autocomplete: 'off', placeholder: ph || '' }))
                     .append('<span class="bkm-hint"></span>');
  }
  function delBtn() { return $('<td>').append('<button type="button" class="btn btn-default btn-sm bkm-del bkm-edit-only" title="Hapus baris"><i class="fa fa-times text-danger"></i></button>'); }

  function addUpah(r) {
    r = r || {};
    var $absen = $('<select class="form-control w-md" name="attendance">').append(opt('', '—', false));
    $.each(ABSEN, function (i, a) { $absen.append(opt(a[0], a[0] + ' · ' + a[1], (r.attendance || 'K') === a[0])); });
    var $tr = $('<tr>').data('linenokey', r.linenokey || 0)
      .append('<td class="bkm-no"></td>')
      .append(cell(lookupInput('employeecode', 'employee', 'w-lg', 'NPK / nama')))
      .append(cell($absen))
      .append(cell(lookupInput('actcode', 'activity', 'w-md', 'Kode aktivitas')))
      .append(cell(lookupInput('locationcode', 'block', 'w-sm', 'Blok')))
      .append(cell(input('mandays', 'w-xs text-right', { inputmode: 'decimal' }).val(r.mandays !== undefined ? r.mandays : 1)))
      .append(cell(input('output', 'w-sm text-right', { inputmode: 'decimal' }).val(r.output || 0)))
      .append(cell(input('unit', 'w-xs').val(r.unit || '')))
      .append(cell(input('chargeunit', 'w-sm').val(r.chargeunit || $('#h-vehicle').val())))
      .append(cell($('<input type="time" class="form-control w-sm" name="in_fin">').val(r.in_fin || '')))
      .append(cell($('<input type="time" class="form-control w-sm" name="out_fin">').val(r.out_fin || '')))
      .append(cell(input('allowance_code', 'w-sm').val(r.allowance_code || '')))
      .append(cell(input('allowance_amt', 'w-sm text-right', { inputmode: 'decimal' }).val(r.allowance_amt || 0)))
      .append(cell(input('remarks', 'w-lg').val(r.remarks || '')))
      .append(delBtn());
    $tr.find('[name=employeecode]').val(r.employeecode || '');
    $tr.find('[name=actcode]').val(r.actcode || '');
    $tr.find('[name=locationcode]').val(r.locationcode || '');
    if (r.employee_nama) names['employee|' + r.employeecode] = r.employee_nama;
    if (r.act_nama) names['activity|' + r.actcode] = r.act_nama;
    $('#tbl-upah tbody').append($tr);
    $tr.find('[data-lookup]').each(function () { hintFor($(this)); });
    renumber();
    return $tr;
  }

  function addKend(r) {
    r = r || {};
    var $kat = $('<select class="form-control w-md" name="categorytransport">').append(opt('', '—', false));
    $.each(KATEGORI, function (i, k) { $kat.append(opt(k, k, r.categorytransport === k)); });
    var $tr = $('<tr>').data('linenokey', r.linenokey || 0)
      .append('<td class="bkm-no"></td>')
      .append(cell(lookupInput('vehiclecode', 'vehicle', 'w-lg', 'Kode / no. polisi')))
      .append(cell(lookupInput('employeecode', 'employee', 'w-md', 'NPK pengemudi')))
      .append(cell(lookupInput('helpercode', 'employee', 'w-md', 'NPK helper')))
      .append(cell(lookupInput('actcode', 'activity', 'w-md', 'Kode aktivitas')))
      .append(cell(lookupInput('locationcode', 'block', 'w-sm', 'Blok')))
      .append(cell($kat))
      .append(cell(input('time', 'w-md', { placeholder: '07:00-11:30' }).val(r.jam || r.time || '')))
      .append(cell(input('hours', 'w-xs text-right', { inputmode: 'decimal' }).val(r.hours || 0)))
      .append(cell(input('trip', 'w-xs text-right', { inputmode: 'numeric' }).val(r.trip || 0)))
      .append(cell(input('output', 'w-sm text-right', { inputmode: 'decimal' }).val(r.output || 0)))
      .append(cell(input('unit', 'w-xs').val(r.unit || '')))
      .append(cell(input('chargeunit', 'w-sm').val(r.chargeunit || '')))
      .append(cell(input('remarks', 'w-lg').val(r.remarks || '')))
      .append(delBtn());
    $tr.find('[name=vehiclecode]').val(r.vehiclecode || $('#h-vehicle').val());
    $tr.find('[name=employeecode]').val(r.employeecode || '');
    $tr.find('[name=helpercode]').val(r.helpercode || '');
    $tr.find('[name=actcode]').val(r.actcode || '');
    $tr.find('[name=locationcode]').val(r.locationcode || '');
    if (r.vehicle_nama) names['vehicle|' + r.vehiclecode] = r.vehicle_nama;
    if (r.employee_nama) names['employee|' + r.employeecode] = r.employee_nama;
    if (r.helper_nama) names['employee|' + r.helpercode] = r.helper_nama;
    if (r.act_nama) names['activity|' + r.actcode] = r.act_nama;
    $('#tbl-kend tbody').append($tr);
    $tr.find('[data-lookup]').each(function () { hintFor($(this)); });
    renumber();
    return $tr;
  }

  function renumber() {
    $.each(['upah', 'kend'], function (i, t) {
      var $rows = $('#tbl-' + t + ' tbody tr');
      $rows.each(function (n) { $(this).find('.bkm-no').text(n + 1); });
      $('#cnt-' + t).text($rows.length);
    });
    var hk = 0, out = 0, tj = 0, hr = 0, tr = 0, ko = 0;
    $('#tbl-upah tbody tr').each(function () {
      hk += num($(this).find('[name=mandays]').val()); out += num($(this).find('[name=output]').val()); tj += num($(this).find('[name=allowance_amt]').val());
    });
    $('#tbl-kend tbody tr').each(function () {
      hr += num($(this).find('[name=hours]').val()); tr += num($(this).find('[name=trip]').val()); ko += num($(this).find('[name=output]').val());
    });
    $('#sum-hk').text(fmt(hk)); $('#sum-out').text(fmt(out)); $('#sum-tunj').text(fmt(tj));
    $('#sum-hours').text(fmt(hr)); $('#sum-trip').text(fmt(tr)); $('#sum-kout').text(fmt(ko));
  }

  // "07:00-11:30" -> 4.5 jam otomatis
  $(document).on('change', '#tbl-kend [name=time]', function () {
    var m = /^(\d{1,2})[:.](\d{2})\s*-\s*(\d{1,2})[:.](\d{2})$/.exec($.trim($(this).val()));
    if (m) {
      var a = (+m[1]) * 60 + (+m[2]), b = (+m[3]) * 60 + (+m[4]);
      if (b < a) b += 24 * 60;
      $(this).closest('tr').find('[name=hours]').val(Math.round((b - a) / 60 * 100) / 100);
      renumber();
    }
  });
  $(document).on('input change', '.bkm-editor input, .bkm-editor select', function () { setDirty(true); renumber(); });
  $(document).on('click', '.bkm-del', function () { $(this).closest('tr').remove(); setDirty(true); renumber(); });
  $('#btn-add-upah').on('click', function () { addUpah().find('[name=employeecode]').focus(); setDirty(true); });
  $('#btn-add-kend').on('click', function () { addKend().find('[name=vehiclecode]').focus(); setDirty(true); });

  $('#btn-load-gang').on('click', function () {
    var gang = $.trim($('#h-gang').val());
    if (!gang) { alert('Isi Kemandoran (Gang) terlebih dahulu.'); $('#h-gang').focus(); return; }
    $.post(URL.gang, { kode_pt: pt(), gangcode: gang }, function (res) {
      var exist = {};
      $('#tbl-upah [name=employeecode]').each(function () { exist[$.trim($(this).val())] = 1; });
      var n = 0;
      $.each(res.data || [], function (i, r) {
        if (exist[r.kode]) return;
        names['employee|' + r.kode] = r.nama;
        addUpah({ employeecode: r.kode, employee_nama: r.nama }); n++;
      });
      setDirty(true);
      alert(n ? n + ' anggota kemandoran ditambahkan.' : 'Tidak ada anggota baru untuk ditambahkan.');
    }, 'json');
  });

  // ---------- kumpulkan & simpan ----------
  function rows(sel, fields) {
    var out = [];
    $(sel + ' tbody tr').each(function () {
      var $tr = $(this), r = { linenokey: $tr.data('linenokey') || 0 };
      $.each(fields, function (i, f) { r[f] = $.trim($tr.find('[name=' + f + ']').val() || ''); });
      out.push(r);
    });
    return out;
  }
  function payload() {
    return {
      header: {
        bkmno: state.bkmno, fcba: pt(), bkmdate: isoToDmy($('#h-date').val()), sectioncode: $('#h-section').val(),
        gangcode: $.trim($('#h-gang').val()), supervisi1: $.trim($('#h-supervisi').val()), vehiclecode: $.trim($('#h-vehicle').val())
      },
      upah: rows('#tbl-upah', ['employeecode', 'attendance', 'actcode', 'locationcode', 'mandays', 'output', 'unit', 'chargeunit', 'in_fin', 'out_fin', 'allowance_code', 'allowance_amt', 'remarks']),
      kendaraan: rows('#tbl-kend', ['vehiclecode', 'employeecode', 'helpercode', 'actcode', 'locationcode', 'categorytransport', 'time', 'hours', 'trip', 'output', 'unit', 'chargeunit', 'remarks'])
    };
  }
  function clientCheck(p) {
    var e = [];
    if (!p.header.bkmdate) e.push('Tanggal BKM wajib diisi.');
    if (!p.upah.length && !p.kendaraan.length) e.push('Isi minimal satu baris upah karyawan atau aktivitas kendaraan.');
    $.each(p.upah, function (i, r) { if (!r.employeecode) e.push('Upah baris ' + (i + 1) + ': karyawan wajib diisi.'); });
    $.each(p.kendaraan, function (i, r) { if (!r.vehiclecode) e.push('Kendaraan baris ' + (i + 1) + ': kendaraan wajib diisi.'); });
    return e;
  }

  $('#btn-simpan').on('click', function () {
    var p = payload(), err = clientCheck(p);
    if (err.length) return showErrors(err);
    var $b = $(this).prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Menyimpan...');
    $.post(URL.save, { payload: JSON.stringify(p) }, function (res) {
      if (res.ok) {
        setDirty(false); showErrors([]);
        openBkm(res.bkmno, function () { alert('BKM ' + res.bkmno + ' berhasil disimpan.'); });
        loadList();
      } else { showErrors(res.errors); }
    }, 'json').fail(function () { showErrors(['Gagal menghubungi server. Coba lagi.']); })
      .always(function () { $b.prop('disabled', false).html('<i class="fa fa-save"></i> Simpan BKM'); });
  });

  $('#btn-hapus').on('click', function () {
    if (!confirm('Hapus BKM ' + state.bkmno + '? Tindakan ini tidak bisa dibatalkan.')) return;
    $.post(URL.del, { bkmno: state.bkmno }, function (res) {
      if (res.ok) { setDirty(false); closeEditor(); loadList(); } else showErrors(res.errors);
    }, 'json');
  });
  function posting(flag) {
    var msg = flag ? 'Posting BKM ' + state.bkmno + '? Setelah diposting data tidak bisa diubah.' : 'Batalkan posting BKM ' + state.bkmno + '?';
    if (state.dirty && flag) { alert('Simpan perubahan terlebih dahulu sebelum posting.'); return; }
    if (!confirm(msg)) return;
    $.post(URL.post, { bkmno: state.bkmno, flag: flag ? '1' : '0' }, function (res) {
      if (res.ok) { openBkm(state.bkmno); loadList(); } else showErrors(res.errors);
    }, 'json');
  }
  $('#btn-posting').on('click', function () { posting(true); });
  $('#btn-unposting').on('click', function () { posting(false); });

  // ---------- buka / reset editor ----------
  function resetEditor() {
    state = { bkmno: '', posted: false, dirty: false };
    showErrors([]);
    $('#h-bkmno').val(''); $('#h-pt').val($('#f-pt').val()).prop('disabled', false);
    $('#h-date').val('<?php echo $today; ?>'); $('#h-section').val('2');
    $('#h-gang,#h-supervisi,#h-vehicle').val('').trigger('change');
    $('#tbl-upah tbody, #tbl-kend tbody').empty();
    renumber(); applyMode();
  }
  function applyMode() {
    var isNew = !state.bkmno;
    $('#ed-title').text(isNew ? 'BKM Baru' : state.bkmno);
    $('#ed-status').attr('class', 'bkm-badge ' + (isNew ? 'new' : state.posted ? 'posted' : 'draft')).text(isNew ? 'Baru' : state.posted ? 'Sudah posting' : 'Draft');
    $('#bkm-editor').toggleClass('bkm-readonly', state.posted);
    $('.bkm-edit-only').toggle(!state.posted);
    $('#btn-hapus').toggle(!isNew && !state.posted);
    $('#btn-posting').toggle(!isNew && !state.posted);
    $('#btn-unposting').toggle(!isNew && state.posted && IS_ADMIN);
    $('#h-pt').prop('disabled', !isNew);
  }
  function showEditor() {
    $('#bkm-list-panel').hide(); $('#bkm-editor').show();
    $('html,body').scrollTop(0);
  }
  function closeEditor() {
    if (state.dirty && !confirm('Perubahan belum disimpan. Tutup tanpa menyimpan?')) return;
    setDirty(false); $('#bkm-editor').hide(); $('#bkm-list-panel').show();
  }
  function openBkm(bkmno, done) {
    $.post(URL.get, { bkmno: bkmno }, function (res) {
      if (!res.ok) { alert((res.errors || ['BKM tidak ditemukan.']).join('\n')); return; }
      var h = res.header;
      resetEditor();
      state.bkmno = h.bkmno; state.posted = h.postingflg === '1';
      $('#h-bkmno').val(h.bkmno); $('#h-pt').val($.trim(h.fcba)); $('#h-date').val(dmyToIso(h.bkmdate_txt));
      $('#h-section').val(h.sectioncode || '');
      if (h.gang_nama) names['gang|' + h.gangcode] = h.gang_nama;
      if (h.supervisi1_nama) names['employee|' + h.supervisi1] = h.supervisi1_nama;
      if (h.vehicle_nama) names['vehicle|' + h.vehiclecode] = h.vehicle_nama;
      $('#h-gang').val(h.gangcode || ''); $('#h-supervisi').val(h.supervisi1 || ''); $('#h-vehicle').val(h.vehiclecode || '');
      $('#h-gang,#h-supervisi,#h-vehicle').each(function () { hintFor($(this)); });
      $.each(res.upah || [], function (i, r) { addUpah(r); });
      $.each(res.kendaraan || [], function (i, r) { addKend(r); });
      $('#ed-meta').text('Dibuat ' + (h.createdate || '').substr(0, 16) + ' oleh ' + (h.fcentry || '-') +
                         (h.lastupdate ? ' · diubah ' + h.lastupdate.substr(0, 16) + ' oleh ' + (h.fcedit || '-') : ''));
      setDirty(false); applyMode(); showEditor();
      if (done) done();
    }, 'json');
  }

  $('#btn-baru').on('click', function () { resetEditor(); $('#ed-meta').text(''); showEditor(); addUpah(); setDirty(false); });
  $('#btn-tutup').on('click', closeEditor);

  // ---------- daftar ----------
  function loadList() {
    var $body = $('#bkm-list-body').html('<tr><td colspan="10" class="bkm-empty"><i class="fa fa-spinner fa-spin"></i> Memuat...</td></tr>');
    $.post(URL.list, { kode_pt: $('#f-pt').val(), tgl1: isoToDmy($('#f-tgl1').val()), tgl2: isoToDmy($('#f-tgl2').val()), q: $('#f-q').val() }, function (res) {
      $body.empty();
      if (!res.data || !res.data.length) {
        $body.append($('<tr>').append($('<td colspan="10" class="bkm-empty">').text(res.message || 'Belum ada BKM pada periode ini.')));
        return;
      }
      $.each(res.data, function (i, r) {
        var posted = r.postingflg === '1';
        $body.append($('<tr class="bkm-row">').data('bkmno', r.bkmno)
          .append($('<td>').append($('<strong>').text(r.bkmno)))
          .append($('<td>').text(r.bkmdate))
          .append($('<td>').text(r.section_nama || r.sectioncode || '-'))
          .append($('<td>').text(r.gang_nama ? r.gangcode + ' · ' + r.gang_nama : (r.gangcode || '-')))
          .append($('<td>').text(r.vehiclecode || '-'))
          .append($('<td class="text-right">').text(r.jml_upah))
          .append($('<td class="text-right">').text(fmt(num(r.total_hk))))
          .append($('<td class="text-right">').text(r.jml_kendaraan))
          .append($('<td>').append($('<span class="bkm-badge">').addClass(posted ? 'posted' : 'draft').text(posted ? 'Posting' : 'Draft')))
          .append('<td><button type="button" class="btn btn-default btn-sm"><i class="fa fa-folder-open-o"></i> Buka</button></td>'));
      });
    }, 'json');
  }
  $('#btn-cari').on('click', loadList);
  $('#f-q').on('keydown', function (e) { if (e.key === 'Enter') loadList(); });
  $('#f-pt').on('change', loadList);
  $(document).on('click', '#bkm-list-body tr.bkm-row', function () { openBkm($(this).data('bkmno')); });

  $('#h-pt').on('change', function () { names = {}; units = {}; });
  loadList();
})(jQuery);
</script>
