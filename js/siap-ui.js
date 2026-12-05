/*
 * SIAP UI — perilaku antarmuka global (dimuat di akhir views/mainmenu.php).
 *  - Menu samping geser (off-canvas) di layar kecil
 *  - Tabel lebar otomatis dibungkus agar bisa digeser horizontal
 *  - Indikator loading (NProgress) untuk setiap request AJAX
 */
(function ($, window, document) {
  'use strict';

  var MOBILE = 991;
  var $body = $('body');

  function isMobile() { return window.innerWidth <= MOBILE; }
  function openSidebar() { $body.addClass('siap-sidebar-open'); }
  function closeSidebar() { $body.removeClass('siap-sidebar-open'); }

  // 1. Tombol menu: di mobile buka/tutup off-canvas (capture phase agar
  //    handler bawaan Gentelella yang mengecilkan sidebar tidak ikut jalan).
  //    Debounce: FastClick di perangkat sentuh bisa mengirim klik ganda (sintetis + asli).
  var lastToggle = 0;
  document.addEventListener('click', function (e) {
    var t = e.target.closest ? e.target.closest('#menu_toggle') : null;
    if (t && isMobile()) {
      e.preventDefault();
      e.stopPropagation();
      if (e.stopImmediatePropagation) e.stopImmediatePropagation();
      var now = Date.now();
      if (now - lastToggle < 450) return;
      lastToggle = now;
      $body.hasClass('siap-sidebar-open') ? closeSidebar() : openSidebar();
    }
  }, true);

  $(document).on('click', '.siap-overlay, .siap-sidebar-close', function () {
    // abaikan "klik hantu" yang datang tepat setelah tombol menu diketuk
    if (Date.now() - lastToggle < 450) return;
    closeSidebar();
  });
  $(document).on('keydown', function (e) { if (e.key === 'Escape') closeSidebar(); });
  // Klik link menu tujuan (bukan induk dropdown) -> tutup menu
  $(document).on('click', '#sidebar-menu .child_menu a[href]', function () { if (isMobile()) closeSidebar(); });
  $(window).on('resize', function () { if (!isMobile()) closeSidebar(); });

  // Geser sentuh ke kiri untuk menutup menu
  (function () {
    var startX = null;
    document.addEventListener('touchstart', function (e) {
      if ($body.hasClass('siap-sidebar-open')) startX = e.touches[0].clientX;
    }, { passive: true });
    document.addEventListener('touchend', function (e) {
      if (startX !== null && e.changedTouches[0].clientX - startX < -60) closeSidebar();
      startX = null;
    }, { passive: true });
  })();

  // 2. Bungkus tabel agar responsif
  function wrapTables(root) {
    $(root || document).find('.right_col table, .modal table').each(function () {
      var $t = $(this);
      if ($t.data('siapWrapped')) return;
      var $p = $t.parent();
      if ($p.is('.siap-table-scroll, .table-responsive, .dataTables_scrollBody, .dataTables_scrollHead, .dataTables_scrollHeadInner, td, th')) {
        $t.data('siapWrapped', true);
        return;
      }
      // Tabel di dalam form layout kecil (mis. kalender) tidak perlu dibungkus
      if ($t.closest('.ui-datepicker, .datepicker').length) return;
      $t.wrap('<div class="siap-table-scroll"></div>').data('siapWrapped', true);
    });
  }

  // 3. Tandai menu modul aktif & gulirkan ke tampilan (topbar bisa digeser di HP)
  function focusActiveModule() {
    var $active = $('.siap-modules li.active');
    if ($active.length) {
      var list = $active.parent()[0];
      // geser hanya bila modul aktif berada di luar area yang terlihat
      var delta = $active[0].getBoundingClientRect().right - list.getBoundingClientRect().right;
      if (delta > 0) list.scrollLeft += delta + 40;
    }
  }

  // 4. Indikator loading AJAX
  if (window.NProgress) {
    window.NProgress.configure({ showSpinner: false, trickleSpeed: 150 });
    $(document).ajaxStart(function () { window.NProgress.start(); });
    $(document).ajaxStop(function () { window.NProgress.done(); });
  }

  // 5. Sesi habis saat AJAX (status 401 dari hook) -> arahkan ke login
  $(document).ajaxError(function (e, xhr) {
    if (xhr && (xhr.status === 401 || xhr.status === 403)) {
      var msg = 'Akses ditolak.';
      try { msg = JSON.parse(xhr.responseText).message || msg; } catch (err) {}
      if (xhr.status === 401) {
        alert(msg + '\nSilakan login kembali.');
        window.location.href = (window.SIAP_BASE || '/siap/') + 'index.php/siap';
      } else {
        alert(msg);
      }
    }
  });

  $(function () {
    wrapTables();
    focusActiveModule();
    // Tabel yang dimuat belakangan (modal/AJAX)
    if (window.MutationObserver) {
      var pending = null;
      new MutationObserver(function () {
        clearTimeout(pending);
        pending = setTimeout(function () { wrapTables(); }, 120);
      }).observe(document.body, { childList: true, subtree: true });
    }
  });
})(jQuery, window, document);
