<?php 
session_start();
ob_start();
if(!isset($_SESSION["login"])) {
    header("Location: ../../auth/login.php?pesan=belum_login");
    exit;
} else if ($_SESSION["role"] != 'admin') {
    header("Location: ../../auth/login.php?pesan=Akses_Ditolak");
    exit;
}

$judul = "Edit Data Lokasi Presensi";
include('../layout/header.php');
require_once('../../config.php');

// 1. Ambil ID dengan aman untuk mencegah error di baris 46
$id = isset($_GET['id']) ? $_GET['id'] : (isset($_POST['id']) ? $_POST['id'] : null);

if(isset($_POST['Update'])){
    $id = $_POST['id'];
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
    if(empty($nama_lokasi)) { $pesan_kesalahan .= "Nama lokasi wajib diisi<br>"; }

    if(!empty($pesan_kesalahan)){
        $_SESSION['validasi'] = $pesan_kesalahan;
    } else {
        // Update menggunakan data lengkap sesuai foto
        $result = mysqli_query($connection, "UPDATE lokasi_presensi SET 
            nama_lokasi='$nama_lokasi', 
            alamat_lokasi='$alamat_lokasi', 
            tipe_lokasi='$tipe_lokasi', 
            latitude='$latitude', 
            longitude='$longitude', 
            radius='$radius', 
            zona_waktu='$zona_waktu', 
            jam_masuk='$jam_masuk', 
            jam_pulang='$jam_pulang' 
            WHERE id=$id");
            
        $_SESSION['berhasil'] = "Data Berhasil Di Update";
        header("Location: lokasi_presensi.php");
        exit;
    }
}

// 2. Query untuk menampilkan data ke dalam form input
$result = mysqli_query($connection, "SELECT * FROM lokasi_presensi WHERE id = '$id'");
while($lokasi = mysqli_fetch_array($result)) {
    $nama_lokasi = $lokasi['nama_lokasi'];
    $alamat_lokasi = $lokasi['alamat_lokasi'];
    $tipe_lokasi = $lokasi['tipe_lokasi'];
    $latitude = $lokasi['latitude'];
    $longitude = $lokasi['longitude'];
    $radius = $lokasi['radius'];
    $zona_waktu = $lokasi['zona_waktu'];
    $jam_masuk = $lokasi['jam_masuk'];
    $jam_pulang = $lokasi['jam_pulang'];
}
?>

<div class="page-body">
    <div class="container-xl">
        <div class="card col-md-6">
            <div class="card-body">
                <form action="" method="POST">
                    <div class="mb-3">
                        <label>Nama Lokasi</label>
                        <input type="text" class="form-control" name="nama_lokasi" value="<?= $nama_lokasi ?>">
                    </div>
                    <div class="mb-3">
                        <label>Alamat Lokasi</label>
                        <input type="text" class="form-control" name="alamat_lokasi" value="<?= $alamat_lokasi ?>">
                    </div>
                    <div class="mb-3">
                        <label>Tipe Lokasi</label>
                        <input type="text" class="form-control" name="tipe_lokasi" value="<?= $tipe_lokasi ?>">
                    </div>
                    <div class="mb-3">
                        <label>Latitude</label>
                        <input type="text" class="form-control" name="latitude" value="<?= $latitude ?>">
                    </div>
                    <div class="mb-3">
                        <label>Longitude</label>
                        <input type="text" class="form-control" name="longitude" value="<?= $longitude ?>">
                    </div>
                    <div class="mb-3">
                        <label>Radius</label>
                        <input type="text" class="form-control" name="radius" value="<?= $radius ?>">
                    </div>
                    <div class="mb-3">
                        <label>Zona Waktu</label>
                        <input type="text" class="form-control" name="zona_waktu" value="<?= $zona_waktu ?>">
                    </div>
                    <div class="mb-3">
                        <label>Jam Masuk</label>
                        <input type="time" class="form-control" name="jam_masuk" value="<?= $jam_masuk ?>">
                    </div>
                    <div class="mb-3">
                        <label>Jam Pulang</label>
                        <input type="time" class="form-control" name="jam_pulang" value="<?= $jam_pulang ?>">
                    </div>

                    <input type="hidden" value="<?= $id ?>" name="id">
                    <button type="submit" name="Update" class="btn btn-primary">Update</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include('../layout/footer.php'); ?>