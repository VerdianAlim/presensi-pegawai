<?php 
session_start();
require_once('../../config.php');

if(!isset($_SESSION["login"])) {
    header("Location: ../../auth/login.php?pesan=belum_login");
    exit;
} else if ($_SESSION["role"] != 'admin') {
    header("Location: ../../auth/login.php?pesan=Akses_Ditolak");
    exit;
}

$judul = "Detail Pegawai";
include('../layout/header.php');

// Ambil ID dari URL
$id = $_GET['id'];

// Query JOIN untuk mendapatkan data lengkap
$result = mysqli_query($connection, "SELECT users.username, users.status, users.role, pegawai.* FROM users JOIN pegawai ON users.id_pegawai = pegawai.id WHERE pegawai.id = $id");
?>

<div class="page-body">
    <div class="container-xl">
        <?php while($pegawai = mysqli_fetch_array($result)) : ?>
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <table class="table">
                            <tr>
                                <td>Nama</td>
                                <td>: <?= $pegawai['nama'] ?></td>
                            </tr>
                            <tr>
                                <td>Jenis Kelamin</td>
                                <td>: <?= $pegawai['jenis_kelamin'] ?></td>
                            </tr>
                            <tr>
                                <td>Alamat</td>
                                <td>: <?= $pegawai['alamat'] ?></td>
                            </tr>
                            <tr>
                                <td>No. Handphone</td>
                                <td>: <?= $pegawai['no_handphone'] ?></td>
                            </tr>
                            <tr>
                                <td>Jabatan</td>
                                <td>: <?= $pegawai['jabatan'] ?></td>
                            </tr>
                            <tr>
                                <td>Username</td>
                                <td>: <?= $pegawai['username'] ?></td>
                            </tr>
                            <tr>
                                <td>Role</td>
                                <td>: <?= $pegawai['role'] ?></td>
                            </tr>
                            <tr>
                                <td>Lokasi Presensi</td>
                                <td>: <?= $pegawai['lokasi_presensi'] ?></td>
                            </tr>
                            <tr>
                                <td>Status</td>
                                <td>: <?= $pegawai['status'] ?></td>
                            </tr>
                        </table>
                        <div class="mt-3">
                            <a href="pegawai.php" class="btn btn-secondary">Kembali</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-body text-center">
                        <img src="../../assets/img/foto_pegawai/<?= $pegawai['foto'] ?>" class="img-fluid rounded shadow-sm" style="max-height: 450px;" alt="Foto Pegawai">
                    </div>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<?php include('../layout/footer.php'); ?>