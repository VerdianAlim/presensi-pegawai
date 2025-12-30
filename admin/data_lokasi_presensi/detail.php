<?php 
session_start();
if(!isset($_SESSION["login"])) {
  header("Location: ../../auth/login.php?pesan=belum_login");
}else if ($_SESSION["role"] != 'admin') {
  header("Location: ../../auth/login.php?pesan=Akses_Ditolak");
}
$judul = "Detail Lokasi Presensi";
include('../layout/header.php');
require_once('../../config.php');
$id = $_GET['id']; 
$result = mysqli_query($connection, "SELECT * FROM lokasi_presensi WHERE id=$id");
?>

<?php while($lokasi = mysqli_fetch_array($result)) : ?>

<div class="page-body">
          <div class="container-xl">

          <div class="row">
            <div class="col-md-6">
                <div class="card">
                   <div class="card-body">

                   
            <table class="table">
                <tr>
                    <td>Nama lokasi</td>
                    <td>: <?= $lokasi['nama_lokasi'] ?></td>
                </tr>
                <tr>
                    <td>Alamat lokasi</td>
                    <td>: <?= $lokasi['alamat_lokasi'] ?></td>
                </tr>
                <tr>
                    <td>Tipe lokasi</td>
                    <td>: <?= $lokasi['tipe_lokasi'] ?></td>
                </tr>
                <tr>
                    <td>Latitude</td>
                    <td>: <?= $lokasi['latitude'] ?></td>
                </tr>
                <tr>
                    <td>Longitude</td>
                    <td>: <?= $lokasi['longitude'] ?></td>
                </tr>
                <tr>
                    <td>Radius</td>
                    <td>: <?= $lokasi['radius'] ?></td>
                </tr>
                <tr>
                    <td>Zona Waktu</td>
                    <td>: <?= $lokasi['zona_waktu'] ?></td>
                </tr>
                <tr>
                    <td>Jam Masuk</td>
                    <td>: <?= $lokasi['jam_masuk'] ?></td>
                </tr>
                <tr>
                    <td>Jam Pulang</td>
                    <td>: <?= $lokasi['jam_pulang'] ?></td>
                </tr>
            </table>

                   </div> 
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                   <div class="card-body">

                   <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d587.8593855088745!2d<?= $lokasi['longitude'] ?>!3d-<?= $lokasi['latitude'] ?>!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e79bee1d614652b%3A0x6bba915067d7615e!2sKantor%20JTV%20Madiun!5e0!3m2!1sid!2sid!4v1766028679448!5m2!1sid!2sid" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    
                   </div> 
                </div>
            </div>
          </div>

          </div>

</div>

<?php endwhile; ?>