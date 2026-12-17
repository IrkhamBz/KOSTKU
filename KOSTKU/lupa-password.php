<?php
session_start();
?>
<!doctype html>
<html lang="id">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <title>KOSTKU - Lupa Password</title>
    <link rel="icon" type="image/png" href="assets/img/logo.png" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="assets/css/adminlte.css" />
  </head>
  <body class="login-page bg-body-secondary">
    <main class="login-box">
      <h1 class="login-logo"><img src="assets/img/logo.png" width="64" class="rounded mb-2" alt="KOSTKU"><br><b>KOSTKU</b></h1>
      <div class="card">
        <div class="card-body login-card-body">
          <p class="login-box-msg">Lupa Password</p>
          <p>Reset password dilakukan oleh pengelola kost. Caranya:</p>
          <ol class="ps-3">
            <li>Hubungi pengelola kost dan sebutkan <b>username</b> akun Anda.</li>
            <li>Pengelola mengatur password baru melalui menu <b>Penghuni &rarr; Edit &rarr; Reset Password</b>.</li>
            <li>Masuk dengan password baru, lalu ubah lewat menu <b>Profil</b>.</li>
          </ol>
          <div class="d-grid gap-2 mt-3">
            <a href="./" class="btn btn-primary"><i class="bi bi-arrow-left"></i> Kembali ke Login</a>
          </div>
        </div>
      </div>
    </main>
  </body>
</html>
