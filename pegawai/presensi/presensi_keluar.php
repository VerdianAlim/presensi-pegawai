<?php 
session_start();
require_once('../../config.php');

// Set timezone secara manual jika belum ada di config.php
date_default_timezone_set('Asia/Jakarta');

if (isset($_POST['btn_keluar'])) {
    $id_presensi = $_POST['id_presensi'];
    
    // Mengambil jam saat ini dari PHP (Asia/Jakarta)
    $jam_keluar = date('H:i:s'); 

    // Update data ke database
    $result = mysqli_query($connection, "UPDATE presensi SET jam_keluar = '$jam_keluar' WHERE id = '$id_presensi'");

    if ($result) {
        $_SESSION['berhasil'] = "Presensi Keluar Berhasil!";
        header("Location: ../home/home.php");
        exit;
    } else {
        $_SESSION['validasi'] = "Gagal memproses data: " . mysqli_error($connection);
        header("Location: ../home/home.php");
        exit;
    }
}
?>