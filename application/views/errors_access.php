<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Akses Ditolak · SIAP</title>
<link href="<?php echo base_url(); ?>css/siap-theme.css" rel="stylesheet">
</head>
<body class="siap-standalone">
  <main class="siap-message-card">
    <div class="siap-message-icon" aria-hidden="true"><?php echo $status == 403 ? '🔒' : '⚠️'; ?></div>
    <h1><?php echo $status == 403 ? 'Akses ditolak' : 'Terjadi kendala'; ?></h1>
    <p><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></p>
    <div class="siap-message-actions">
      <a class="siap-btn siap-btn-primary" href="<?php echo site_url('siap/home'); ?>">Kembali ke Beranda</a>
      <a class="siap-btn" href="javascript:history.back()">Halaman sebelumnya</a>
    </div>
    <small>Jika Anda merasa seharusnya memiliki akses, hubungi administrator SIAP.</small>
  </main>
</body>
</html>
