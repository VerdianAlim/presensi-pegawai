<?php 
session_start();
ob_start();
if(!isset($_SESSION["login"])) {
  header("Location: ../../auth/login.php?pesan=belum_login");
}else if ($_SESSION["role"] != 'admin') {
  header("Location: ../../auth/login.php?pesan=Akses_Ditolak");
}
$judul = "Tambah Lokasi Presensi";
include('../layout/header.php');
require_once('../../config.php');

if(isset($_POST['submit'])) {
    $nama_lokasi = htmlspecialchars($_POST['nama_lokasi']);
    $alamat_lokasi = htmlspecialchars($_POST['alamat_lokasi']);
    $tipe_lokasi = htmlspecialchars($_POST['tipe_lokasi']);
    $latitude = htmlspecialchars($_POST['latitude']);
    $longitude = htmlspecialchars($_POST['longitude']);
    $radius = htmlspecialchars($_POST['radius']);
    $zona_waktu = htmlspecialchars($_POST['zona_waktu']);
    $jam_masuk = htmlspecialchars($_POST['jam_masuk']);
    $jam_pulang = htmlspecialchars($_POST['jam_pulang']);

    $pesan_kesalahan = "";

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        if(empty($nama_lokasi)){ $pesan_kesalahan .= "Nama lokasi wajib diisi<br>"; }
        if(empty($alamat_lokasi)){ $pesan_kesalahan .= "Alamat lokasi wajib diisi<br>"; }
        if(empty($tipe_lokasi)){ $pesan_kesalahan .= "Tipe lokasi wajib diisi<br>"; }
        if(empty($latitude)){ $pesan_kesalahan .= "Latitude wajib diisi<br>"; }
        if(empty($longitude)){ $pesan_kesalahan .= "Longitude wajib diisi<br>"; }
        if(empty($radius)){ $pesan_kesalahan .= "Radius wajib diisi<br>"; }
        if(empty($zona_waktu)){ $pesan_kesalahan .= "Zona waktu wajib diisi<br>"; }
        if(empty($jam_masuk)){ $pesan_kesalahan .= "Jam masuk wajib diisi<br>"; }
        if(empty($jam_pulang)){ $pesan_kesalahan .= "Jam pulang wajib diisi<br>"; }

        if($pesan_kesalahan != ""){
            $_SESSION['validasi'] = $pesan_kesalahan;
        } else {
            $result = mysqli_query($connection, "INSERT INTO lokasi_presensi(nama_lokasi, alamat_lokasi, tipe_lokasi, latitude, longitude, radius, zona_waktu, jam_masuk, jam_pulang) VALUES ('$nama_lokasi','$alamat_lokasi','$tipe_lokasi','$latitude','$longitude','$radius','$zona_waktu','$jam_masuk','$jam_pulang')");

            if ($result) {
                $_SESSION['berhasil'] = 'DATA BERHASIL DI SIMPAN';
                header("Location: lokasi_presensi.php");
                exit;
            }
        }
    }
} // TUTUP IF SUBMIT
?>

<div class="page-body">
    <div class="container-xl">
        <div class="card col-md-6">
            <div class="card-body">
                <form action="<?= base_url('admin/data_lokasi_presensi/tambah.php') ?>" method="POST">
                    <div class="mb-3">
                        <label>Nama Lokasi</label>
                        <input type="text" class="form-control" name="nama_lokasi">
                    </div>
                    <div class="mb-3">
                        <label>Alamat Lokasi</label>
                        <input type="text" class="form-control" name="alamat_lokasi">
                    </div>
                    <div class="mb-3">
                        <label>Tipe Lokasi</label>
                        <select name="tipe_lokasi" class="form-control">
                            <option value="">Pilih Tipe Lokasi</option>
                            <option value="Pusat">Pusat</option>
                            <option value="Cabang">Cabang</option>
                        </select>    
                    </div>
                    <div class="mb-3">
                        <label>Latitude</label>
                        <input type="text" class="form-control" name="latitude">
                    </div>
                    <div class="mb-3">
                        <label>Longitude</label>
                        <input type="text" class="form-control" name="longitude">
                    </div>
                    <div class="mb-3">
                        <label>Radius</label>
                        <input type="text" class="form-control" name="radius">
                    </div>
                    <div class="mb-3">
                        <label>Zona Waktu</label>
                        <select name="zona_waktu" class="form-control">
                            <option value="">Pilih Zona Waktu</option>
                            <option value="WIB">WIB</option>
                            <option value="WITA">WITA</option>
                            <option value="WIT">WIT</option>
                        </select>    
                    </div>
                    <div class="mb-3">
                        <label>Jam Masuk</label>
                        <input type="time" class="form-control" name="jam_masuk">
                    </div>
                    <div class="mb-3">
                        <label>Jam Pulang</label>
                        <input type="time" class="form-control" name="jam_pulang">
                    </div>
                    <button type="submit" class="btn btn-primary" name="submit">Kirim</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include('../layout/footer.php'); ?>