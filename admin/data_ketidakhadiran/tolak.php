<?php
session_start();
require_once('../../config.php');

$id = $_GET['id'];

// Update status menjadi REJECT
$query = mysqli_query($connection, "UPDATE ketidakhadiran SET status = 'REJECT' WHERE id = '$id'");

if ($query) {
    echo "<script>alert('Permohonan berhasil ditolak!'); window.location.href='ketidakhadiran.php';</script>";
} else {
    echo "Gagal memproses data: " . mysqli_error($connection);
}
?>