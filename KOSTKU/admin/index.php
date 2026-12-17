<?php
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING & ~E_DEPRECATED);
session_start();
date_default_timezone_set("asia/jakarta");
if (!isset($_SESSION['admin'])) {
  header("location: ../");
  exit;
}
require_once '../config.php';
require_once '../fungsi.php';
$db = new Database();
$p = $_GET['page'];   // nama halaman, dipakai untuk menandai menu aktif
?>

<!doctype html>
<html lang="id">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <title>KOSTKU | Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/styles/overlayscrollbars.min.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" crossorigin="anonymous" />
    <link rel="icon" type="image/png" href="../assets/img/logo.png" />
    <link rel="stylesheet" href="../assets/css/adminlte.css" />
  </head>
  <body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">
      <!--begin::Header-->
      <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" aria-label="Toggle sidebar"><i class="bi bi-list"></i></a>
            </li>
          </ul>
          <ul class="navbar-nav ms-auto">
            <li class="nav-item dropdown user-menu">
              <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                <img src="../assets/img/avatar-admin.png" class="user-image rounded-circle shadow" alt="User" />
                <span class="d-none d-xl-inline"><?=$_SESSION['nama']?></span>
              </a>
              <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                <li class="user-header text-bg-primary">
                  <img src="../assets/img/avatar-admin.png" class="rounded-circle shadow" alt="User" />
                  <p><?=$_SESSION['nama']?><small>Admin / Pengelola</small></p>
                </li>
                <li class="user-footer">
                  <a href="./?page=profil" class="btn btn-outline-secondary">Profil</a>
                  <a href="../logout.php" class="btn btn-outline-danger float-end">Keluar</a>
                </li>
              </ul>
            </li>
          </ul>
        </div>
      </nav>
      <!--end::Header-->
      <!--begin::Sidebar-->
      <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
          <a href="./" class="brand-link">
            <img src="../assets/img/logo.png" alt="KOSTKU" class="brand-image rounded shadow" />
            <span class="brand-text fw-light">KOSTKU</span>
          </a>
        </div>
        <div class="sidebar-wrapper">
          <nav class="mt-2" aria-label="Main navigation">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" data-accordion="false" id="navigation">
              <li class="nav-item">
                <a href="./" class="nav-link <?php if($p==''){echo 'active';} ?>">
                  <i class="nav-icon bi bi-speedometer2"></i>
                  <p>Dashboard</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./?page=kamar" class="nav-link <?php if(strpos($p,'kamar')!==false){echo 'active';} ?>">
                  <i class="nav-icon bi bi-door-open"></i>
                  <p>Kamar</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./?page=penghuni" class="nav-link <?php if(strpos($p,'penghuni')!==false){echo 'active';} ?>">
                  <i class="nav-icon bi bi-people"></i>
                  <p>Penghuni</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./?page=pembayaran" class="nav-link <?php if(strpos($p,'pembayaran')!==false){echo 'active';} ?>">
                  <i class="nav-icon bi bi-cash-coin"></i>
                  <p>Pembayaran</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./?page=aduan" class="nav-link <?php if(strpos($p,'aduan')!==false){echo 'active';} ?>">
                  <i class="nav-icon bi bi-chat-left-text"></i>
                  <p>Aduan</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./?page=pengaturan" class="nav-link <?php if(strpos($p,'pengaturan')!==false){echo 'active';} ?>">
                  <i class="nav-icon bi bi-gear"></i>
                  <p>Pengaturan</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./?page=profil" class="nav-link <?php if(strpos($p,'profil')!==false){echo 'active';} ?>">
                  <i class="nav-icon bi bi-person-circle"></i>
                  <p>Profil</p>
                </a>
              </li>
            </ul>
          </nav>
        </div>
      </aside>
      <!--end::Sidebar-->

      <!--begin::App Main-->
      <?php
      require_once 'route.php';
      ?>
      <!--end::App Main-->

      <footer class="app-footer">
        <div class="float-end d-none d-sm-inline">KOSTKU - Sistem Informasi Pengelolaan Kost</div>
        <strong>Copyright &copy; <?= date('Y') ?></strong>
      </footer>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/browser/overlayscrollbars.browser.es6.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>
    <script src="../assets/js/adminlte.js"></script>
    <script>
      document.addEventListener('DOMContentLoaded', function () {
        const sidebarWrapper = document.querySelector('.sidebar-wrapper');
        const isMobile = window.innerWidth <= 992;
        if (sidebarWrapper && globalThis.OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined && !isMobile) {
          OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
            scrollbars: { theme: 'os-theme-light', autoHide: 'leave', clickScroll: true },
          });
        }
      });
    </script>
  </body>
</html>
