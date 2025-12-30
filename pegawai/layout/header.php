<?php 
// Pastikan file config sudah dipanggil di file utama yang meng-include header ini
// Ambil data dari session yang sudah di-set saat login
$nama_user = $_SESSION['nama'] ?? 'Pegawai';
$jabatan_user = $_SESSION['jabatan'] ?? 'Staff';
$foto_user = $_SESSION['foto'] ?? 'default.png';
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge"/>
    <title><?= $judul ?> - Presensi Pegawai</title>
    
    <link href="<?= base_url('assets/css/tabler.min.css') ?>" rel="stylesheet"/>
    <link href="<?= base_url('assets/css/tabler-vendors.min.css') ?>" rel="stylesheet"/>
    <link href="<?= base_url('assets/css/demo.min.css') ?>" rel="stylesheet"/>
    
    <style>
      @import url('https://rsms.me/inter/inter.css');
      :root {
        --tblr-font-sans-serif: 'Inter Var', -apple-system, BlinkMacSystemFont, San Francisco, Segoe UI, Roboto, Helvetica Neue, sans-serif;
      }
      body {
        font-feature-settings: "cv03", "cv04", "cv11";
      }
      /* Style untuk menandai menu yang sedang dibuka */
      .nav-item.active .nav-link {
        background-color: rgba(32, 107, 196, 0.1);
        color: #206bc4;
        font-weight: bold;
        border-radius: 4px;
      }
    </style>
  </head>
  <body>
    <div class="page">
      <header class="navbar navbar-expand-md d-print-none">
        <div class="container-xl">
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-menu">
            <span class="navbar-toggler-icon"></span>
          </button>
          <h1 class="navbar-brand navbar-brand-autodark d-none-navbar-horizontal pe-0 pe-md-3">
            <a href="../home/home.php" class="navbar-brand navbar-brand-autodark">
    <img src="../../assets/img/logojtv.png" height="70" alt="Logo" class="navbar-brand-image">
</a>
          </h1>
          
          <div class="navbar-nav flex-row order-md-last">
            <div class="d-none d-md-flex me-3">
              <a href="?theme=dark" class="nav-link px-0 hide-theme-dark" title="Enable dark mode" data-bs-toggle="tooltip" data-bs-placement="bottom">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 3c.132 0 .263 0 .393 0a7.5 7.5 0 0 0 7.92 12.446a9 9 0 1 1 -8.313 -12.454z" /></svg>
              </a>
              <a href="?theme=light" class="nav-link px-0 hide-theme-light" title="Enable light mode" data-bs-toggle="tooltip" data-bs-placement="bottom">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 12m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" /><path d="M3 12h1m8 -9v1m8 8h1m-9 8v1m-6.4 -15.4l.7 .7m12.1 -.7l-.7 .7m0 11.4l.7 .7m-12.1 -.7l-.7 .7" /></svg>
              </a>
            </div>

            <div class="nav-item dropdown">
              <a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown">
                <span class="avatar avatar-sm" style="background-image: url(<?= base_url('assets/img/foto_pegawai/'.$foto_user) ?>)"></span>
                <div class="d-none d-xl-block ps-2">
                  <div><?= $nama_user ?></div>
                  <div class="mt-1 small text-muted"><?= $jabatan_user ?></div>
                </div>
              </a>
              <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                <a href="<?= base_url('pegawai/profil/profil.php') ?>" class="dropdown-item">Profil</a>
                <a href="<?= base_url('pegawai/profil/ubah_password.php') ?>" class="dropdown-item">Ubah Password</a>
                <div class="dropdown-divider"></div>
                <a href="<?= base_url('auth/logout.php') ?>" class="dropdown-item text-danger">Logout</a>
              </div>
            </div>
          </div>
        </div>
      </header>

      <header class="navbar-expand-md">
        <div class="collapse navbar-collapse" id="navbar-menu">
          <div class="navbar">
            <div class="container-xl">
              <ul class="navbar-nav">
                
                <li class="nav-item <?= ($judul == 'Home') ? 'active' : '' ?>">
                  <a class="nav-link" href="<?= base_url('pegawai/home/home.php') ?>">
                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                      <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l-2 0l9 -9l9 9l-2 0" /><path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7" /><path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6" /></svg>
                    </span>
                    <span class="nav-link-title">Home</span>
                  </a>
                </li>

                <li class="nav-item <?= ($judul == 'Rekap Presensi') ? 'active' : '' ?>">
                  <a class="nav-link" href="<?= base_url('pegawai/presensi/rekap_presensi.php') ?>">
                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                      <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 5h10a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2z" /><path d="M9 3v2" /><path d="M15 3v2" /><path d="M9 11h6" /><path d="M9 15h4" /></svg>
                    </span>
                    <span class="nav-link-title">Rekap Presensi</span>
                  </a>
                </li>

                <li class="nav-item <?= ($judul == 'Register Wajah') ? 'active' : '' ?>">
                    <a class="nav-link" href="<?= base_url('pegawai/presensi/register_face.php') ?>">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 8v-2a2 2 0 0 1 2 -2h2" /><path d="M4 16v2a2 2 0 0 0 2 2h2" /><path d="M16 4h2a2 2 0 0 1 2 2v2" /><path d="M16 20h2a2 2 0 0 0 2 -2v-2" /><path d="M9 10l.01 0" /><path d="M15 10l.01 0" /><path d="M9 14a3 3 0 0 0 6 0" /></svg>
                        </span>
                        <span class="nav-link-title">Register Wajah</span>
                    </a>
                </li>

                <li class="nav-item <?= ($judul == 'Ketidakhadiran') ? 'active' : '' ?>">
                  <a class="nav-link" href="<?= base_url('pegawai/ketidakhadiran/ketidakhadiran.php') ?>">
                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                       <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 12h4l3 8l4 -16l3 8h4" /></svg>
                    </span>
                    <span class="nav-link-title">Izin / Sakit</span>
                  </a>
                </li>

              </ul>
            </div>
          </div>
        </div>
      </header>

      <div class="page-wrapper">
        <div class="page-header d-print-none">
          <div class="container-xl">
            <div class="row g-2 align-items-center">
              <div class="col">
                <h2 class="page-title">
                  <?= $judul ?>
                </h2>
              </div>
            </div>
          </div>
        </div>