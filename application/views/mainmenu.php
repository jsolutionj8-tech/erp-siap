<?php include "inifiles.php";
$controller = $this->router->fetch_class();
$logo = $this->master->get_logo('png');
if (!isset($_SESSION)) {
  session_start();
}

// Daftar modul utama: [kunci hak_akses, controller, label, ikon]
$siap_modules = array(
  array(null,         'dashboard',  'Dashboard',     'fa-tachometer'),
  array('payroll',    'payroll',    'HC & Payroll',  'fa-users'),
  array('accounting', 'accounting', 'Accounting',    'fa-calculator'),
  array('inventory',  'inventory',  'Inventory',     'fa-cubes'),
  array('pabrik',     'pabrik',     'Pabrik',        'fa-industry'),
  array('teknik',     'teknik',     'Teknik',        'fa-wrench'),
  array('spk',        'spk',        'SPK & BAHP',    'fa-file-text-o'),
  array('sales',      'sales',      'Sales',         'fa-truck'),
  array('grl',        'landclear',  'GRL',           'fa-map-o'),
);
$siap_can = function ($key) use ($hak_akses) {
  return $key === null || (isset($hak_akses[$key]) && is_array($hak_akses[$key]) && in_array('t', $hak_akses[$key]));
};
$siap_user  = $this->session->userdata['logged_in'];
$siap_foto  = empty($_SESSION['foto']) ? base_url() . 'img/nopic.png' : $_SESSION['foto'];
$siap_title = isset($judul) ? $judul : '';
$siap_module_label = 'Beranda';
foreach ($siap_modules as $m) {
  if ($m[1] === $controller) { $siap_module_label = $m[2]; }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#1f6b45">
  <link rel="icon" type="image/png" href="<?php echo base_url(); ?>img/erp-siap-favicon.png">
  <title><?php echo $siap_title ? htmlspecialchars($siap_title) . ' · ' : ''; ?>ERP-SIAP WEB — Sistem Informasi Aplikasi Perkebunan</title>

  <link href="<?php echo base_url(); ?>bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?php echo base_url(); ?>vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
  <link href="<?php echo base_url(); ?>vendors/nprogress/nprogress.css" rel="stylesheet">
  <link href="<?php echo base_url(); ?>build/css/custom.min.css" rel="stylesheet">
  <link href="<?php echo base_url(); ?>css/global.css" rel="stylesheet">
  <!-- Tema SIAP (tampilan modern & responsif) -->
  <link href="<?php echo base_url(); ?>css/siap-theme.css?v=3" rel="stylesheet">

  <script>window.SIAP_BASE = '<?php echo base_url(); ?>';</script>
  <script src="<?php echo base_url(); ?>js/jquery.min.js"></script>
  <script src="<?php echo base_url(); ?>bootstrap/js/bootstrap.min.js"></script>
  <script src="<?php echo base_url(); ?>js/autoNumeric.js"></script>
  <script src="<?php echo base_url(); ?>js/formSubmit.js"></script>
  <script src="<?php echo base_url(); ?>js/global.js"></script>
  <script src="<?php echo base_url(); ?>js/report_modal.js"></script>
</head>

<body class="nav-md siap-app siap-module-<?php echo htmlspecialchars($controller); ?>">
  <div class="container body">
    <div class="main_container">

      <!-- ============ SIDEBAR ============ -->
      <div class="col-md-3 left_col" id="siap-sidebar">
        <div class="left_col scroll-view">
          <div class="siap-brand">
            <a href="<?php echo site_url('siap/home'); ?>" class="siap-brand-link">
              <img src="<?php echo base_url(); ?>img/erp-siap-icon.png" alt="Logo ERP-SIAP WEB" class="siap-brand-logo">
              <span class="siap-brand-text">
                <strong>ERP-SIAP <em>WEB</em></strong>
                <small>PT. Almed Kreasi Bersatu</small>
              </span>
            </a>
            <button type="button" class="siap-sidebar-close" aria-label="Tutup menu">&times;</button>
          </div>

          <div class="siap-profile">
            <img src="<?php echo $siap_foto; ?>" alt="" class="siap-avatar">
            <div class="siap-profile-info">
              <span class="siap-profile-name"><?php echo htmlspecialchars($siap_user['nama']); ?></span>
              <span class="siap-profile-npk">NPK <?php echo htmlspecialchars(trim($siap_user['npk'])); ?></span>
            </div>
          </div>

          <div class="siap-sidebar-module">
            <i class="fa <?php foreach ($siap_modules as $m) { if ($m[1] === $controller) echo $m[3]; } ?>"></i>
            <?php echo $siap_module_label; ?>
          </div>

          <div id="sidebar-menu" class="main_menu_side hidden-print main_menu">
            <div class="menu_section">
              <ul class="nav side-menu">
                <?php if (isset($sideMenu)) {
                  include($sideMenu);
                } ?>
              </ul>
            </div>
          </div>
        </div>
      </div>
      <div class="siap-overlay" aria-hidden="true"></div>

      <!-- ============ TOP NAVIGATION ============ -->
      <div class="top_nav">
        <div class="nav_menu">
          <nav class="siap-topbar">
            <div class="nav toggle">
              <a id="menu_toggle" role="button" aria-label="Buka/tutup menu"><i class="fa fa-bars"></i></a>
            </div>

            <ul class="siap-modules" role="menubar">
              <li class="<?php echo ($controller == 'siap') ? 'active' : ''; ?>">
                <a href="<?php echo site_url('siap/home'); ?>"><i class="fa fa-home"></i><span>Beranda</span></a>
              </li>
              <?php foreach ($siap_modules as $m) {
                if (!$siap_can($m[0])) continue; ?>
                <li class="<?php echo ($controller == $m[1]) ? 'active' : ''; ?>">
                  <a href="<?php echo site_url($m[1]); ?>"><i class="fa <?php echo $m[3]; ?>"></i><span><?php echo $m[2]; ?></span></a>
                </li>
              <?php } ?>
            </ul>

            <div class="siap-user dropdown">
              <a href="javascript:;" class="dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                <img src="<?php echo $siap_foto; ?>" alt="" class="siap-avatar-sm">
                <span class="siap-user-name hidden-xs"><?php echo htmlspecialchars($siap_user['nama']); ?></span>
                <span class="fa fa-angle-down"></span>
              </a>
              <ul class="dropdown-menu dropdown-menu-right">
                <li class="dropdown-header"><?php echo htmlspecialchars($siap_user['nama']); ?><br><small>NPK <?php echo htmlspecialchars(trim($siap_user['npk'])); ?></small></li>
                <li><a href="<?php echo site_url('setup/detail_info_personal/' . $siap_user['iduser']); ?>"><i class="fa fa-user"></i> Profil &amp; Ganti Password</a></li>
                <li><a href="<?php echo site_url('setup/approval'); ?>"><i class="fa fa-check-square-o"></i> Persetujuan Dokumen</a></li>
                <li class="divider"></li>
                <li><a href="<?php echo site_url('login/logout'); ?>"><i class="fa fa-sign-out"></i> Keluar</a></li>
              </ul>
            </div>
          </nav>
        </div>
      </div>

      <!-- ============ KONTEN ============ -->
      <div class="right_col" role="main">
        <?php if ($siap_title || isset($view)) { ?>
          <div class="siap-page-header">
            <div class="siap-breadcrumb">
              <a href="<?php echo site_url('siap/home'); ?>"><i class="fa fa-home"></i></a>
              <span>/</span> <a href="<?php echo site_url($controller == 'siap' ? 'siap/home' : $controller); ?>"><?php echo $siap_module_label; ?></a>
              <?php if ($siap_title) { ?><span>/</span> <?php echo htmlspecialchars($siap_title); ?><?php } ?>
            </div>
            <?php if ($siap_title) { ?><h1 class="siap-page-title"><?php echo htmlspecialchars($siap_title); ?></h1><?php } ?>
          </div>
        <?php } ?>

        <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12">
            <?php if (isset($view)) {
              include($view);
            } else {
              include(APPPATH . 'views/home_dashboard.php');
            } ?>
          </div>
        </div>
      </div>

      <footer class="siap-footer">
        <span>SIAP v4.0 · Sistem Informasi Aplikasi Perkebunan</span>
        <span class="hidden-xs">&copy; <?php echo date('Y'); ?> PT. Almed Kreasi Bersatu</span>
      </footer>
    </div>
  </div>

  <script src="<?php echo base_url(); ?>vendors/fastclick/lib/fastclick.js"></script>
  <script src="<?php echo base_url(); ?>vendors/nprogress/nprogress.js"></script>
  <script src="<?php echo base_url(); ?>build/js/custom.min.js"></script>
  <script src="<?php echo base_url(); ?>js/jquery.PrintArea.js"></script>
  <script src="<?php echo base_url(); ?>js/jquery.dataTables.js"></script>
  <script src="<?php echo base_url(); ?>js/metisMenu.min.js"></script>
  <script src="<?php echo base_url(); ?>js/jquery.jstepper.min.js"></script>
  <script src="<?php echo base_url(); ?>js/jquery.plugin.min.js"></script>
  <script src="<?php echo base_url(); ?>js/jquery.timeentry.min.js"></script>
  <script type="text/javascript" src="<?php echo base_url(); ?>js/maskinput.js"></script>
  <script type="text/javascript" src="<?php echo base_url(); ?>js/jquery.SimpleMask.js"></script>
  <script src="<?php echo base_url(); ?>js/jquery.browser.min.js"></script>
  <script src="<?php echo base_url(); ?>js/jquery.alerts-1.1/jquery.alerts.js"></script>
  <link href="<?php echo base_url(); ?>js/jquery.alerts-1.1/jquery.alerts.css" rel="stylesheet" type="text/css">
  <!-- UI SIAP: menu mobile, tabel responsif, indikator loading -->
  <script src="<?php echo base_url(); ?>js/siap-ui.js?v=3"></script>

  <!-- Modal pilihan export laporan -->
  <div class="modal fade" id="report-modal" tabindex="-1" role="dialog" aria-labelledby="report-modal-label" aria-hidden="true">
    <div class="modal-dialog">
      <div id="report-modal-content" class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
          <h4 class="modal-title" id="report-modal-label">Pilih Format Laporan</h4>
        </div>
        <div id="modal-container">
          <div class="modal-body siap-export-choices">
            <button class="btn btn-primary" type="button" id='report_pdf'><i class="fa fa-file-pdf-o"></i> PDF</button>
            <button class="btn btn-success" type="button" id='report_excel'><i class="fa fa-file-excel-o"></i> Excel</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>

</html>
