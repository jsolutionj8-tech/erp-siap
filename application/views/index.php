<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#1f6b45">
  <link rel="icon" type="image/png" href="<?php echo base_url(); ?>img/erp-siap-favicon.png">
  <title>Masuk · ERP-SIAP WEB — Sistem Informasi Aplikasi Perkebunan</title>
  <link href="<?php echo base_url(); ?>vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
  <link href="<?php echo base_url(); ?>css/siap-theme.css?v=3" rel="stylesheet">
</head>

<body class="siap-standalone">
  <main class="siap-login-card" id="siap-login">
    <div class="siap-login-head">
      <img src="<?php echo base_url(); ?>img/erp-siap-logo.jpg" alt="ERP-SIAP WEB — Sistem Informasi Aplikasi Perkebunan" class="siap-login-banner">
      <p>PT. Almed Kreasi Bersatu</p>
    </div>

    <?php foreach (array('warning_message' => 'error', 'error_message' => 'error', 'logout_message' => 'ok') as $key => $kind) {
      if (isset($$key)) { ?>
        <div class="siap-alert siap-alert-<?php echo $kind; ?>" role="alert"><?php echo htmlspecialchars($$key); ?></div>
    <?php }
    } ?>

    <form method="POST" action="<?php echo site_url('login/user_login_process'); ?>" id="siap-login-form" novalidate>
      <div class="siap-field">
        <label for="npk">Nomor NPK</label>
        <div class="siap-input-wrap">
          <input type="text" id="npk" name="npk" inputmode="numeric" autocomplete="username" placeholder="Contoh: 150302801" required autofocus>
        </div>
      </div>
      <div class="siap-field">
        <label for="password">Password</label>
        <div class="siap-input-wrap">
          <input type="password" id="password" name="password" autocomplete="current-password" placeholder="Masukkan password" required>
          <button type="button" class="siap-toggle-pass" aria-label="Tampilkan password" title="Tampilkan password"><i class="fa fa-eye"></i></button>
        </div>
      </div>
      <button type="submit" class="siap-btn siap-btn-primary"><i class="fa fa-sign-in"></i> Masuk</button>
    </form>

    <p class="siap-login-foot">
      Lupa password? Hubungi administrator SIAP.<br>
      SIAP v4.0 &copy; <?php echo date('Y'); ?> PT. Almed Kreasi Bersatu
    </p>
  </main>

  <script>
    (function () {
      var form = document.getElementById('siap-login-form');
      var pass = document.getElementById('password');
      var npk = document.getElementById('npk');
      document.querySelector('.siap-toggle-pass').addEventListener('click', function () {
        var show = pass.type === 'password';
        pass.type = show ? 'text' : 'password';
        this.innerHTML = show ? '<i class="fa fa-eye-slash"></i>' : '<i class="fa fa-eye"></i>';
        this.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
      });
      form.addEventListener('submit', function (e) {
        if (!npk.value.trim() || !pass.value) {
          e.preventDefault();
          var box = document.querySelector('.siap-alert') || document.createElement('div');
          box.className = 'siap-alert siap-alert-error';
          box.textContent = 'NPK dan password wajib diisi.';
          form.parentNode.insertBefore(box, form);
          (npk.value.trim() ? pass : npk).focus();
          return;
        }
        var btn = form.querySelector('button[type=submit]');
        btn.disabled = true;
        btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Memeriksa...';
      });
    })();
  </script>
</body>

</html>
