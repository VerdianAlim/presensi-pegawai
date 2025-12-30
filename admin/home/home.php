<?php 
session_start();
require_once('../../config.php');

// Proteksi Admin
if(!isset($_SESSION["login"])) {
    header("Location: ../../auth/login.php?pesan=belum_login");
    exit;
} else if ($_SESSION["role"] != 'admin') {
    header("Location: ../../auth/login.php?pesan=Akses_Ditolak");
    exit;
}

$judul = "Home";
include('../layout/header.php'); 

// Ambil Data Statistik Riil dari Database
$pegawai = mysqli_query($connection, "SELECT id FROM pegawai");
$total_pegawai = mysqli_num_rows($pegawai);

// Contoh query untuk data lainnya (bisa disesuaikan dengan tabel presensi Yang Mulia)
// $hadir = mysqli_query($connection, "SELECT id FROM presensi WHERE status='Hadir'");
// $total_hadir = mysqli_num_rows($hadir);

// 1. Hitung Total Pegawai Aktif
$pegawai_aktif = mysqli_query($connection, "SELECT * FROM pegawai");
$total_pegawai_aktif = mysqli_num_rows($pegawai_aktif);
// 2. Hitung Jumlah Hadir Hari Ini
$tanggal_hari_ini = date('Y-m-d');
$hadir = mysqli_query($connection, "SELECT * FROM presensi WHERE tanggal_masuk = '$tanggal_hari_ini'");
$total_hadir = mysqli_num_rows($hadir);

// 3. Hitung Sakit, Izin & Cuti Hari Ini (yang sudah di-approve)
$izin = mysqli_query($connection, "SELECT * FROM ketidakhadiran WHERE tanggal = '$tanggal_hari_ini' AND status = 'APPROVE'");
$total_izin = mysqli_num_rows($izin);

// 4. Hitung Jumlah Alpa
// Rumus: Total Pegawai - (Hadir + Izin)
$total_alpa = $total_pegawai_aktif - ($total_hadir + $total_izin);
?>



<div class="page-body">
    <div class="container-xl">
        <div class="row row-deck row-cards">
            <div class="col-12">
                <div class="row row-cards">
                    
                    <div class="row row-cards">
  <div class="col-sm-6 col-lg-3">
    <div class="card card-sm">
      <div class="card-body">
        <div class="row align-items-center">
          <div class="col-auto">
            <span class="bg-primary text-white avatar">
              <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" /><path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" /></svg>
            </span>
          </div>
          <div class="col">
            <div class="font-weight-medium">Total Pegawai Aktif</div>
            <div class="text-muted"><?= $total_pegawai_aktif ?> Orang</div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-sm-6 col-lg-3">
    <div class="card card-sm">
      <div class="card-body">
        <div class="row align-items-center">
          <div class="col-auto">
            <span class="bg-success text-white avatar">
              <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l5 5l10 -10" /></svg>
            </span>
          </div>
          <div class="col">
            <div class="font-weight-medium">Jumlah Hadir</div>
            <div class="text-muted"><?= $total_hadir ?> Orang Hari Ini</div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-sm-6 col-lg-3">
    <div class="card card-sm">
      <div class="card-body">
        <div class="row align-items-center">
          <div class="col-auto">
            <span class="bg-danger text-white avatar">
              <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 10l4 4m0 -4l-4 4" /><circle cx="12" cy="12" r="9" /></svg>
            </span>
          </div>
          <div class="col">
            <div class="font-weight-medium">Jumlah Alpa</div>
            <div class="text-muted"><?= $total_alpa ?> Orang Hari Ini</div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-sm-6 col-lg-3">
    <div class="card card-sm">
      <div class="card-body">
        <div class="row align-items-center">
          <div class="col-auto">
            <span class="bg-info text-white avatar">
              <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 12h4l3 8l4 -16l3 8h4" /></svg>
            </span>
          </div>
          <div class="col">
            <div class="font-weight-medium">Sakit, Izin & Cuti</div>
            <div class="text-muted"><?= $total_izin ?> Orang Hari Ini</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

                </div>
            </div>
        </div>
    </div>
</div>

<?php include('../layout/footer.php'); ?>