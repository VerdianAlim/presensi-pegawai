<?php
session_start();
require_once('../../config.php');

if (isset($_POST['submit'])) {
    $id_pegawai = $_POST['id_pegawai'];
    $keterangan = $_POST['keterangan'];
    $tanggal    = $_POST['tanggal'];
    $deskripsi  = $_POST['deskripsi'];
    $status     = "PENDING";

    // Proses Upload File
    $file_name = $_FILES['file']['name'];
    $file_tmp  = $_FILES['file']['tmp_name'];
    $file_ext  = pathinfo($file_name, PATHINFO_EXTENSION);
    
    // Beri nama unik pada file agar tidak tertukar
    $nama_file_baru = "ketidakhadiran_" . time() . "." . $file_ext;
    $folder_tujuan  = "../../assets/file_ketidakhadiran/";

    if (move_uploaded_file($file_tmp, $folder_tujuan . $nama_file_baru)) {
        $query = mysqli_query($connection, "INSERT INTO ketidakhadiran (id_pegawai, keterangan, tanggal, deskripsi, file, status) 
                 VALUES ('$id_pegawai', '$keterangan', '$tanggal', '$deskripsi', '$nama_file_baru', '$status')");

        if ($query) {
            echo "<script>alert('Pengajuan berhasil dikirim!'); window.location.href='ketidakhadiran.php';</script>";
        } else {
            echo "Error: " . mysqli_error($connection);
        }
    } else {
        echo "<script>alert('Gagal mengunggah file!'); window.history.back();</script>";
    }
}
?>