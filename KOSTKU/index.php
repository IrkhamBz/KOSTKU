<?php
session_start();
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING & ~E_DEPRECATED);   // ubah ke error_reporting(E_ALL); kalau sedang mencari error
require_once 'config.php';

// kalau sudah login, langsung ke halaman sesuai peran
if(isset($_SESSION['admin'])){
  header("location: ./admin");
}elseif(isset($_SESSION['penghuni'])){
  header("location: ./penghuni");
}else{
  $db=new Database();
  $error="";

  if(isset($_POST['clogin'])){
    $user=$_POST['tuser'];
    $pass=$_POST['tpass'];

    // cek apakah username dan password ada di tabel users
    $ada=$db->countWhere("users",['user'=>$user,'pass'=>md5($pass)]);
    if($ada>0){
      $data=$db->get("users",['user'=>$user]);
      $role=$data['role'];
      $_SESSION['uid']=$data['id'];
      $_SESSION['nama']=$data['nama'];

      if($role=="admin"){
        $_SESSION['admin']=true;
        header("location: ./admin");
      }elseif($role=="penghuni"){
        $_SESSION['penghuni']=true;
        header("location: ./penghuni");
      }
    }else{
      $error="Username atau password salah.";
    }
  }
}
?>

<!doctype html>
<html lang="id">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <title>KOSTKU - Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/styles/overlayscrollbars.min.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" crossorigin="anonymous" />
    <link rel="icon" type="image/png" href="assets/img/logo.png" />
    <link rel="stylesheet" href="assets/css/adminlte.css" />
  </head>
  <body class="login-page bg-body-secondary">
    <main class="login-box">
      <h1 class="login-logo"><img src="assets/img/logo.png" width="64" class="rounded mb-2" alt="KOSTKU"><br><b>KOSTKU</b></h1>
      <div class="card">
        <div class="card-body login-card-body">
          <p class="login-box-msg">Masukkan Username dan Password</p>

          <?php if ($error != "") { ?>
            <div class="alert alert-danger py-2"><?=$error?></div>
          <?php } ?>

          <form action="#" method="post">
            <div class="input-group mb-3">
              <input name="tuser" type="text" class="form-control" placeholder="Username" required />
              <div class="input-group-text"><span class="bi bi-people"></span></div>
            </div>
            <div class="input-group mb-3">
              <input name="tpass" type="password" class="form-control" placeholder="Password" required />
              <div class="input-group-text"><span class="bi bi-lock-fill"></span></div>
            </div>
            <div class="d-grid gap-2">
              <input type="submit" class="btn btn-primary" value="Masuk" name="clogin">
            </div>
          </form>

          <p class="mt-3 mb-1 text-center"><a href="./lupa-password.php">Lupa password?</a></p>
          <p class="mb-0 text-center small text-secondary">Belum punya akun? Hubungi pengelola kost.</p>
        </div>
      </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>
    <script src="assets/js/adminlte.js"></script>
  </body>
</html>
