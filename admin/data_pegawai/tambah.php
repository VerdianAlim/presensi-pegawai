<?php 
session_start();
ob_start();
require_once('../../config.php');

if(isset($_POST['submit'])) {
    // 1. Ambil Data Pegawai & Akun
    $nip = htmlspecialchars($_POST['nip']);
    $nama = htmlspecialchars($_POST['nama']);
    $jenis_kelamin = htmlspecialchars($_POST['jenis_kelamin']);
    $alamat = htmlspecialchars($_POST['alamat']);
    $no_handphone = htmlspecialchars($_POST['no_handphone']);
    $jabatan = htmlspecialchars($_POST['jabatan']);
    $lokasi_presensi = htmlspecialchars($_POST['lokasi_presensi']);
    $username = htmlspecialchars($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = htmlspecialchars($_POST['role']);
    $status = "AKTIF";

    // 2. Logika Simpan Foto ke assets/img/foto_pegawai
    $nama_file = $_FILES['foto']['name'];
    $tmp_file = $_FILES['foto']['tmp_name'];
    $ekstensi = pathinfo($nama_file, PATHINFO_EXTENSION);
    $nama_foto = $nip . '.' . $ekstensi; // Nama file otomatis jadi NIP (misal: PEG-0001.jpg)
    $path = "../../assets/img/foto_pegawai/" . $nama_foto;

    if (move_uploaded_file($tmp_file, $path)) {
        // 3. Simpan ke Tabel Pegawai
        $query_pegawai = "INSERT INTO pegawai (nip, nama, jenis_kelamin, alamat, no_handphone, jabatan, lokasi_presensi, foto) 
                          VALUES ('$nip', '$nama', '$jenis_kelamin', '$alamat', '$no_handphone', '$jabatan', '$lokasi_presensi', '$nama_foto')";
        mysqli_query($connection, $query_pegawai);
        
        $id_pegawai = mysqli_insert_id($connection);

        // 4. Simpan ke Tabel Users
        $query_user = "INSERT INTO users (id_pegawai, username, password, status, role) 
                       VALUES ('$id_pegawai', '$username', '$password', '$status', '$role')";
        $insert_user = mysqli_query($connection, $query_user);

        if ($insert_user) {
            $_SESSION['berhasil'] = 'DATA BERHASIL DISIMPAN';
            header("Location: pegawai.php");
            exit;
        }
    }
}

// LOGIKA AUTO-NIP
$ambil_nip = mysqli_query($connection, "SELECT nip FROM pegawai ORDER BY nip DESC LIMIT 1");
if (mysqli_num_rows($ambil_nip) > 0) {
    $row = mysqli_fetch_assoc($ambil_nip);
    $nip_db = explode("-", $row['nip']);
    $no_baru = (int)$nip_db[1] + 1;
    $nip_baru = "PEG-" . str_pad($no_baru, 4, "0", STR_PAD_LEFT);
} else {
    $nip_baru = "PEG-0001";
}

$judul = "Tambah Pegawai";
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
                                <input type="text" class="form-control" name="nip" value="<?= $nip_baru ?>" readonly>
                            </div>
                            <div class="mb-3">
                                <label>Nama Lengkap</label>
                                <input type="text" class="form-control" name="nama" required>
                            </div>
                            <div class="mb-3">
                                <label>Jenis Kelamin</label>
                                <select name="jenis_kelamin" class="form-control" required>
                                    <option value="LAKI-LAKI">Laki-laki</option>
                                    <option value="PEREMPUAN">Perempuan</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label>Alamat</label>
                                <textarea class="form-control" name="alamat" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label>No Handphone</label>
                                <input type="number" class="form-control" name="no_handphone" required>
                            </div>
                            <div class="mb-3">
                                <label>Foto Pegawai</label>
                                <input type="file" class="form-control" name="foto" required>
                            </div>
                             <div class="mb-3">
                                <label>Status</label>
                                <select name="jenis_kelamin" class="form-control" required>
                                    <option value="AKTIF">AKTIF</option>
                                    <option value="Tidak_Aktif">Tidak Aktif</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                           <div class="mb-3">
    <label>Jabatan</label>
    <select name="jabatan" class="form-control" required>
        <option value="">-- Pilih Jabatan --</option>
        <?php 
        // Mengambil semua data dari tabel jabatan
        $ambil_jabatan = mysqli_query($connection, "SELECT * FROM jabatan ORDER BY jabatan ASC");
        while($row = mysqli_fetch_assoc($ambil_jabatan)) {
            echo "<option value='".$row['jabatan']."'>".$row['jabatan']."</option>";
        }
        ?>
    </select>
</div>
                            <div class="mb-3">
                                <label>Lokasi Presensi</label>
                                <select name="lokasi_presensi" class="form-control" required>
                                    <option value="">-- Pilih Lokasi --</option>
                                    <?php 
                                    $lokasis = mysqli_query($connection, "SELECT * FROM lokasi_presensi ORDER BY nama_lokasi ASC");
                                    while($l = mysqli_fetch_assoc($lokasis)){ echo "<option value='".$l['nama_lokasi']."'>".$l['nama_lokasi']."</option>"; }
                                    ?>
                                </select>
                            </div>
                            <div class="mb-3"><label>Username</label><input type="text" class="form-control" name="username" required></div>
                            <div class="mb-3"><label>Password</label><input type="password" class="form-control" name="password" required></div>
                            <div class="mb-3">
                                <label>Role</label>
                                <select name="role" class="form-control" required>
                                    <option value="pegawai">Pegawai</option>
                                    <option value="admin">Admin</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <button type="submit" name="submit" class="btn btn-primary">Simpan Pegawai & Akun</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include('../layout/footer.php'); ?>