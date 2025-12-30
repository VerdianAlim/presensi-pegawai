<?php
session_start();
require_once('../../config.php');

// Pastikan data dikirim melalui POST
if (isset($_POST['foto'])) {
    $id_pegawai = $_POST['id_pegawai'];
    $tanggal_masuk = date('Y-m-d');
    $jam_masuk = date('H:i:s');
    $foto = $_POST['foto'];

    // Mengolah data foto (base64 ke file image)
    $foto = str_replace('data:image/jpeg;base64,', '', $foto);
    $foto = str_replace(' ', '+', $foto);
    $data_foto = base64_decode($foto);
    $nama_file = 'masuk_' . $id_pegawai . '_' . date('Y-m-d_H-i-s') . '.jpg';
    $path = '../../assets/img/presensi/' . $nama_file;
    file_put_contents($path, $data_foto);

    // Query simpan data presensi
    $result = mysqli_query($connection, "INSERT INTO presensi (id_pegawai, tanggal_masuk, jam_masuk, foto_masuk) 
                                          VALUES ('$id_pegawai', '$tanggal_masuk', '$jam_masuk', '$nama_file')");

    if ($result) {
        // Notifikasi sukses menggunakan session
        $_SESSION['berhasil'] = "Presensi Masuk Berhasil!";
        header("Location: ../home/home.php"); // Kembali ke home
        exit;
    } else {
        die("Gagal menyimpan data: " . mysqli_error($connection));
    }
} else {
    // Jika diakses tanpa data, kembalikan ke home
    header("Location: ../home/home.php");
    exit;
}