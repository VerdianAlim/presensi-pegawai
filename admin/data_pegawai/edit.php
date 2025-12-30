<?php 
session_start();
ob_start();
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

if(isset($_POST['submit'])) {
    $nip = htmlspecialchars($_POST['nip']);
    $nama = htmlspecialchars($_POST['nama']);
    $jenis_kelamin = htmlspecialchars($_POST['jenis_kelamin']);
    $alamat = htmlspecialchars($_POST['alamat']);
    $no_handphone = htmlspecialchars($_POST['no_handphone']);
    $jabatan = htmlspecialchars($_POST['jabatan']);
    $lokasi_presensi = htmlspecialchars($_POST['lokasi_presensi']);
    $username = htmlspecialchars($_POST['username']);
    $role = htmlspecialchars($_POST['role']);
    $status = htmlspecialchars($_POST['status']);
    $foto_lama = $_POST['foto_lama'];

    // Logika Simpan Foto
    if ($_FILES['foto']['error'] === 4) {
        $nama_foto = $foto_lama;
    } else {
        $nama_file = $_FILES['foto']['name'];
        $tmp_file = $_FILES['foto']['tmp_name'];
        $ekstensi = pathinfo($nama_file, PATHINFO_EXTENSION);
        $nama_foto = $nip . '.' . $ekstensi;
        $path = "../../assets/img/foto_pegawai/" . $nama_foto;

        // Hapus foto lama jika filenya ada di folder
        if (file_exists("../../assets/img/foto_pegawai/" . $foto_lama)) {
            unlink("../../assets/img/foto_pegawai/" . $foto_lama);
        }
        move_uploaded_file($tmp_file, $path);
    }

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        // 1. Update Tabel Pegawai
        $query_pegawai = "UPDATE pegawai SET 
            nama = '$nama', 
            jenis_kelamin = '$jenis_kelamin', 
            alamat = '$alamat', 
            no_handphone = '$no_handphone', 
            jabatan = '$jabatan', 
            lokasi_presensi = '$lokasi_presensi', 
            foto = '$nama_foto' 
            WHERE id = $id";
        mysqli_query($connection, $query_pegawai);

        // 2. Update Tabel Users
        if (!empty($_POST['password'])) {
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $query_user = "UPDATE users SET username = '$username', password = '$password', role = '$role', status = '$status' WHERE id_pegawai = $id";
        } else {
            $query_user = "UPDATE users SET username = '$username', role = '$role', status = '$status' WHERE id_pegawai = $id";
        }
        
        $update_user = mysqli_query($connection, $query_user);

        if ($update_user) {
            $_SESSION['berhasil'] = 'DATA BERHASIL DIUPDATE';
            header("Location: pegawai.php");
            exit;
        }
    }
}

// AMBIL DATA LAMA UNTUK FORM
$data_pegawai = mysqli_query($connection, "SELECT pegawai.*, users.username, users.role, users.status FROM pegawai JOIN users ON pegawai.id = users.id_pegawai WHERE pegawai.id = $id");

while($p = mysqli_fetch_assoc($data_pegawai)) {
    $nip = $p['nip'];
    $nama = $p['nama'];
    $jenis_kelamin = $p['jenis_kelamin'];
    $alamat = $p['alamat'];
    $no_handphone = $p['no_handphone'];
    $jabatan = $p['jabatan'];
    $lokasi_presensi = $p['lokasi_presensi'];
    $foto = $p['foto'];
    $username = $p['username'];
    $role = $p['role'];
    $status = $p['status'];
}

$judul = "Edit Pegawai";
include('../layout/header.php');
?>

<div class="page-body">
    <div class="container-xl">
        <div class="card col-md-10">
            <div class="card-body">
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label>NIP</label>
                                <input type="text" class="form-control" name="nip" value="<?= $nip ?>" readonly>
                            </div>
                            <div class="mb-3">
                                <label>Nama Lengkap</label>
                                <input type="text" class="form-control" name="nama" value="<?= $nama ?>" required>
                            </div>
                            <div class="mb-3">
                                <label>Jenis Kelamin</label>
                                <select name="jenis_kelamin" class="form-control" required>
                                    <option <?php if($jenis_kelamin == 'LAKI-LAKI') echo 'selected'; ?> value="LAKI-LAKI">Laki-laki</option>
                                    <option <?php if($jenis_kelamin == 'PEREMPUAN') echo 'selected'; ?> value="PEREMPUAN">Perempuan</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label>Alamat</label>
                                <textarea class="form-control" name="alamat" required><?= $alamat ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label>No Handphone</label>
                                <input type="number" class="form-control" name="no_handphone" value="<?= $no_handphone ?>" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label>Jabatan</label>
                                <select name="jabatan" class="form-control" required>
                                    <?php 
                                    $ambil_jabatan = mysqli_query($connection, "SELECT * FROM jabatan ORDER BY jabatan ASC");
                                    while($row = mysqli_fetch_assoc($ambil_jabatan)) {
                                        $selected = ($row['jabatan'] == $jabatan) ? 'selected' : '';
                                        echo "<option $selected value='".$row['jabatan']."'>".$row['jabatan']."</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label>Lokasi Presensi</label>
                                <select name="lokasi_presensi" class="form-control" required>
                                    <?php 
                                    $lokasis = mysqli_query($connection, "SELECT * FROM lokasi_presensi ORDER BY nama_lokasi ASC");
                                    while($l = mysqli_fetch_assoc($lokasis)){ 
                                        $selected = ($l['nama_lokasi'] == $lokasi_presensi) ? 'selected' : '';
                                        echo "<option $selected value='".$l['nama_lokasi']."'>".$l['nama_lokasi']."</option>"; 
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label>Username</label>
                                <input type="text" class="form-control" name="username" value="<?= $username ?>" required>
                            </div>
                            <div class="mb-3">
                                <label>Password <small class="text-danger">(Kosongkan jika tidak diganti)</small></label>
                                <input type="password" class="form-control" name="password">
                            </div>
                            <div class="mb-3">
                                <label>Role Access</label>
                                <select name="role" class="form-control" required>
                                    <option <?php if($role == 'pegawai') echo 'selected'; ?> value="pegawai">Pegawai</option>
                                    <option <?php if($role == 'admin') echo 'selected'; ?> value="admin">Admin</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label>Status Akun</label>
                                <select name="status" class="form-control" required>
                                    <option <?php if($status == 'Aktif') echo 'selected'; ?> value="Aktif">AKTIF</option>
                                    <option <?php if($status == 'Tidak Aktif') echo 'selected'; ?> value="Tidak Aktif">Tidak Aktif</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label>Foto Pegawai</label>
                                <input type="file" class="form-control" name="foto">
                                <input type="hidden" name="foto_lama" value="<?= $foto ?>">
                                <div class="mt-2">
                                    <small>Foto saat ini: </small><br>
                                    <img src="../../assets/img/foto_pegawai/<?= $foto ?>" width="80px" class="rounded border">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <button type="submit" name="submit" class="btn btn-primary">Update Data Pegawai</button>
                        <a href="pegawai.php" class="btn btn-link">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include('../layout/footer.php'); ?>