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

// Ambil ID dari URL
$id = $_GET['id'];

// 1. Ambil nama file foto sebelum data dihapus agar bisa dihapus dari folder
$ambil_foto = mysqli_query($connection, "SELECT foto FROM pegawai WHERE id=$id");
$data = mysqli_fetch_array($ambil_foto);
$foto = $data['foto'];

// 2. Hapus file foto dari folder assets
if (file_exists("../../assets/img/foto_pegawai/" . $foto)) {
    unlink("../../assets/img/foto_pegawai/" . $foto);
}

// 3. Hapus data dari tabel users (Relasi id_pegawai)
$hapus_user = mysqli_query($connection, "DELETE FROM users WHERE id_pegawai=$id");

// 4. Hapus data dari tabel pegawai
$hapus_pegawai = mysqli_query($connection, "DELETE FROM pegawai WHERE id=$id");

if ($hapus_pegawai) {
    $_SESSION['berhasil'] = 'Data Pegawai Berhasil Dihapus';
    header('Location: pegawai.php');
    exit;
}
?>