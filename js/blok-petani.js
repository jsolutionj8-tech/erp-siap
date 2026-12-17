/* =====================================================================
 * Master Blok -> Petani / Pemilik per blok
 * Satu blok (kode PT + kode blok) dapat memiliki banyak NPK master biodata.
 * Kolom "Petani / Pemilik" ditambahkan otomatis ke setiap baris tabel
 * (baris dibuat oleh lc.js), jadi lc.js tidak perlu diubah.
 * ===================================================================== */
$(function () {
    var $tbody = $('#body1-mandor-sel-id');
    if (!$tbody.length) return;

    var counts = {};          // { kode_blok: jumlah } untuk PT aktif
    var countsPt = null;
    var current = null;       // { pt, blok }
    var chosen = null;        // biodata terpilih { no_npk, nama, ... }
    var searchTimer = null, countTimer = null, searchSeq = 0;

    function site() { return $.trim($('#input-site-id').val() || ''); }
    function rowBlok($tr) {
        // hanya blok yang sudah tersimpan (hidden-blok) yang bisa diberi petani
        return $.trim($tr.find('input[id^="hidden-blok"]').val() || '');
    }
    function errMsg(xhr, fallback) {
        try { var j = JSON.parse(xhr.responseText); if (j && j.message) return j.message; } catch (e) {}
        return fallback || 'Terjadi kesalahan. Coba lagi.';
    }

    // ---------- kolom pada setiap baris ----------
    function ensureCell($tr) {
        if ($tr.children('td.bp-cell').length) return;
        var $btn = $('<button type="button" class="btn btn-default btn-sm bp-btn"></button>');
        $tr.append($('<td class="bp-cell"></td>').append($btn));
    }
    function renderRow($tr) {
        ensureCell($tr);
        var blok = rowBlok($tr), $btn = $tr.find('.bp-btn');
        if (!blok) {
            $btn.prop('disabled', true).attr('title', 'Simpan baris blok terlebih dahulu')
                .removeClass('bp-empty').html('<i class="fa fa-users"></i> -');
            return;
        }
        var n = counts[blok] || 0;
        $btn.prop('disabled', false).attr('title', 'Kelola petani / pemilik blok ' + blok)
            .toggleClass('bp-empty', n === 0)
            .html('<i class="fa fa-users"></i> ' + (n ? '<span class="badge">' + n + '</span> NPK' : 'Tambah'));
    }
    function renderAll() { $tbody.children('tr').each(function () { renderRow($(this)); }); }

    function loadCounts() {
        var pt = site();
        if (!pt) { counts = {}; countsPt = null; renderAll(); return; }
        $.ajax({ type: 'POST', dataType: 'json', url: $('#urlBpCounts').val(), data: { kode_pt: pt } })
            .done(function (r) { counts = (r && r.ok && r.data) ? r.data : {}; countsPt = pt; renderAll(); })
            .fail(function () { counts = {}; renderAll(); });
    }
    function scheduleCounts() { clearTimeout(countTimer); countTimer = setTimeout(loadCounts, 250); }

    // baris baru / dimuat ulang oleh lc.js
    if (window.MutationObserver) {
        new MutationObserver(function () {
            renderAll();
            if (site() !== countsPt) scheduleCounts();
        }).observe($tbody[0], { childList: true });
    }
    // setelah baris disimpan (hidden-blok berubah) perbarui tampilan tombol
    $(document).ajaxComplete(function (e, xhr, opt) {
        if (opt && opt.url && opt.url === $('#urlPost').val()) setTimeout(renderAll, 50);
        if (opt && opt.url && opt.url === $('#urlDelete').val()) scheduleCounts();
    });
    $('#input-site-id').on('change', scheduleCounts);
    renderAll();
    scheduleCounts();

    // ---------- modal ----------
    // markup modal lama di view tidak seimbang (#potensi-modal kurang </div>),
    // jadi modal ini dipindah langsung ke <body> agar tidak ikut tersembunyi.
    var $modal = $('#bp-modal').appendTo('body'), $alert = $('#bp-alert'), $body = $('#bp-body');
    var $search = $('#bp-search'), $results = $('#bp-results'), $ket = $('#bp-ket'), $addBtn = $('#bp-add-btn');

    function showAlert(kind, text) {
        $alert.attr('class', 'alert alert-' + kind).text(text).show();
    }
    function resetAdd() {
        chosen = null; $search.val(''); $ket.val(''); $results.hide().empty();
        $addBtn.prop('disabled', true);
        $('#bp-chosen').text('Pilih NPK dari hasil pencarian.');
    }

    $tbody.on('click', '.bp-btn', function () {
        var blok = rowBlok($(this).closest('tr')), pt = site();
        if (!blok || !pt) return;
        current = { pt: pt, blok: blok };
        $('#bp-blok').text(blok); $('#bp-pt').text(pt);
        $alert.hide(); resetAdd();
        $modal.modal('show');
        loadList();
    });
    $modal.on('shown.bs.modal', function () { $search.trigger('focus'); });

    function loadList() {
        $body.html('<tr><td colspan="7" class="text-center text-muted">Memuat...</td></tr>');
        $.ajax({ type: 'POST', dataType: 'json', url: $('#urlBpList').val(), data: { kode_pt: current.pt, kode_blok: current.blok } })
            .done(function (r) {
                var rows = (r && r.data) || [];
                $body.empty();
                if (!rows.length) {
                    $body.append('<tr><td colspan="7" class="text-center text-muted">Belum ada petani / pemilik untuk blok ini.</td></tr>');
                }
                $.each(rows, function (i, p) {
                    var petani = p.status_biodata === 'PETANI';
                    var $st = $('<span class="label"></span>').addClass(petani ? 'label-warning' : 'label-success').text(petani ? 'Petani' : 'Karyawan');
                    var $nama = $('<td></td>').text(p.nama || '(tidak ada di master biodata)');
                    if (p.tgl_keluar && !petani) $nama.append($('<small class="text-danger"></small>').text(' · keluar ' + p.tgl_keluar));
                    var $del = $('<button type="button" class="btn btn-danger btn-xs bp-del" title="Hapus dari blok"><i class="fa fa-trash-o"></i></button>')
                        .attr('data-npk', p.no_npk).attr('data-nama', p.nama || p.no_npk);
                    $body.append($('<tr></tr>')
                        .append($('<td></td>').text(i + 1))
                        .append($('<td></td>').text(p.no_npk))
                        .append($nama)
                        .append($('<td></td>').append($st))
                        .append($('<td></td>').text(p.keterangan || ''))
                        .append($('<td></td>').text((p.tgl_input || '') + (p.user_insert ? ' · ' + p.user_insert : '')))
                        .append($('<td class="text-center"></td>').append($del)));
                });
                $('#bp-total').text(rows.length + ' NPK terdaftar');
                counts[current.blok] = rows.length;
                renderAll();
                if (r && r.blok_ada === false) showAlert('warning', 'Blok ini tidak ditemukan di master blok.');
            })
            .fail(function (xhr) {
                $body.html('<tr><td colspan="7" class="text-center text-danger"></td></tr>');
                $body.find('td').text(errMsg(xhr, 'Gagal memuat data.'));
            });
    }

    // pencarian biodata
    $search.on('input', function () {
        chosen = null; $addBtn.prop('disabled', true);
        $('#bp-chosen').text('Pilih NPK dari hasil pencarian.');
        var q = $.trim($search.val());
        clearTimeout(searchTimer);
        if (q.length < 2) { $results.hide().empty(); return; }
        searchTimer = setTimeout(function () {
            var seq = ++searchSeq;
            $.ajax({ type: 'POST', dataType: 'json', url: $('#urlBpSearch').val(), data: { q: q } })
                .done(function (r) {
                    if (seq !== searchSeq) return;
                    var rows = (r && r.data) || [];
                    $results.empty();
                    if (!rows.length) $results.append($('<li class="bp-none"></li>').text('Tidak ditemukan.'));
                    $.each(rows, function (i, b) {
                        var petani = b.status_biodata === 'PETANI';
                        $results.append($('<li role="option" tabindex="-1"></li>').data('bio', b)
                            .append($('<span></span>').append($('<b></b>').text(b.no_npk)).append(document.createTextNode(' — ' + b.nama)))
                            .append($('<small></small>').text((petani ? 'Petani' : 'Karyawan') + ' · PT ' + $.trim(b.kode_pt))));
                    });
                    $results.show();
                });
        }, 250);
    });
    function choose(b) {
        chosen = b;
        $search.val(b.no_npk + ' — ' + b.nama);
        $results.hide();
        $addBtn.prop('disabled', false);
        $('#bp-chosen').html('').append('Dipilih: ').append($('<b></b>').text(b.no_npk + ' — ' + b.nama));
        $ket.trigger('focus');
    }
    $results.on('click', 'li', function () { var b = $(this).data('bio'); if (b) choose(b); });
    $search.on('keydown', function (e) {
        var $items = $results.children('li').filter(function () { return !!$(this).data('bio'); });
        if (!$results.is(':visible') || !$items.length) return;
        var idx = $items.index($items.filter('.active'));
        if (e.key === 'ArrowDown') { e.preventDefault(); $items.removeClass('active').eq(Math.min(idx + 1, $items.length - 1)).addClass('active'); }
        else if (e.key === 'ArrowUp') { e.preventDefault(); $items.removeClass('active').eq(Math.max(idx - 1, 0)).addClass('active'); }
        else if (e.key === 'Enter') { e.preventDefault(); choose($items.eq(idx < 0 ? 0 : idx).data('bio')); }
        else if (e.key === 'Escape') { $results.hide(); }
    });
    $(document).on('click', function (e) { if (!$(e.target).closest('.bp-search-wrap').length) $results.hide(); });
    $ket.on('keydown', function (e) { if (e.key === 'Enter' && !$addBtn.prop('disabled')) { e.preventDefault(); $addBtn.click(); } });

    // tambah
    $addBtn.on('click', function () {
        if (!chosen || !current) return;
        $addBtn.prop('disabled', true);
        $.ajax({
            type: 'POST', dataType: 'json', url: $('#urlBpAdd').val(),
            data: { kode_pt: current.pt, kode_blok: current.blok, no_npk: chosen.no_npk, keterangan: $.trim($ket.val()) }
        }).done(function () {
            showAlert('success', 'NPK ' + chosen.no_npk + ' ditambahkan ke blok ' + current.blok + '.');
            resetAdd(); loadList(); $search.trigger('focus');
        }).fail(function (xhr) {
            showAlert('danger', errMsg(xhr, 'Gagal menambahkan.'));
            $addBtn.prop('disabled', false);
        });
    });

    // hapus
    $body.on('click', '.bp-del', function () {
        var npk = $(this).attr('data-npk'), nama = $(this).attr('data-nama');
        if (!confirm('Hapus ' + nama + ' (' + npk + ') dari blok ' + current.blok + '?')) return;
        $.ajax({ type: 'POST', dataType: 'json', url: $('#urlBpDelete').val(), data: { kode_pt: current.pt, kode_blok: current.blok, no_npk: npk } })
            .done(function () { showAlert('success', 'NPK ' + npk + ' dihapus dari blok ' + current.blok + '.'); loadList(); })
            .fail(function (xhr) { showAlert('danger', errMsg(xhr, 'Gagal menghapus.')); });
    });
});
