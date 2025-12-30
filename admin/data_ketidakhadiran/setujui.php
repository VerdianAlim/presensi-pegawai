<?php
session_start();
require_once('../../config.php');

$id = $_GET['id'];

// Update status menjadi APPROVE
$query = mysqli_query($connection, "UPDATE ketidakhadiran SET status = 'APPROVE' WHERE id = '$id'");

if ($query) {
    echo "<script>alert('Permohonan berhasil disetujui!'); window.location.href='ketidakhadiran.php';</script>";
} else {
    echo "Gagal memproses data: " . mysqli_error($connection);
}
?>