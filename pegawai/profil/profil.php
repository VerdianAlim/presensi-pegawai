<?php 
session_start();

// Jalur manual yang paling aman untuk struktur folder Yang Mulia
include_once("../../config.php"); 

$judul = "Profil Saya";

// Include Header
include_once("../layout/header.php");

// Proteksi Sesi
if (!isset($_SESSION['login'])) {
    echo "<script>alert('Silahkan login terlebih dahulu'); window.location.href='../../auth/login.php';</script>";
    exit;
}

// Mengambil data pegawai dari database
$id = $_SESSION['id'];
$ambil_data = mysqli_query($connection, "SELECT * FROM pegawai WHERE id = '$id'");
$data = mysqli_fetch_array($ambil_data);
?>

<div class="page-body">
  <div class="container-xl">
    <div class="row row-cards">
      
      <div class="col-md-4">
        <div class="card">
          <div class="card-body text-center">
            <div class="mb-3">
              <span class="avatar avatar-xl rounded" style="background-image: url(<?= base_url('assets/img/foto_pegawai/'.$data['foto']) ?>); width: 150px; height: 150px;"></span>
            </div>
            <div class="card-title mb-1"><?= $data['nama'] ?></div>
            <div class="text-muted"><?= $data['jabatan'] ?></div>
          </div>
        </div>
      </div>

      <div class="col-md-8">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Informasi Pribadi</h3>
          </div>
          <div class="card-body">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label text-muted">Nama Lengkap</label>
                <div class="form-control-plaintext fw-bold"><?= $data['nama'] ?></div>
              </div>
              <div class="col-md-6">
                <label class="form-label text-muted">NIP</label>
                <div class="form-control-plaintext fw-bold"><?= $data['nip'] ?></div>
              </div>
              <div class="col-md-6">
                <label class="form-label text-muted">Jabatan</label>
                <div class="form-control-plaintext fw-bold"><?= $data['jabatan'] ?></div>
              </div>
              <div class="col-md-6">
                <label class="form-label text-muted">Jenis Kelamin</label>
                <div class="form-control-plaintext fw-bold"><?= $data['jenis_kelamin'] ?></div>
              </div>
              <div class="col-md-12">
                <label class="form-label text-muted">Alamat</label>
                <div class="form-control-plaintext fw-bold"><?= $data['alamat'] ?></div>
              </div>
            </div>
          </div>
          <div class="card-footer text-end">
             <a href="<?= base_url('pegawai/home/home.php') ?>" class="btn btn-secondary">Kembali</a>
             <a href="ubah_password.php" class="btn btn-primary">Ubah Password</a>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<?php 
// Include Footer - Menggunakan jalur relatif yang simpel
include_once("../layout/footer.php"); 
?>