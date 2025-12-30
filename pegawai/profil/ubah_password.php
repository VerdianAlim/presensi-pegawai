<?php 
session_start();
include_once("../../config.php"); 

$judul = "Ubah Password";
include_once("../layout/header.php");

$id = $_SESSION['id'];

// Logika Update Password
if (isset($_POST['update'])) {
    $password_baru = password_hash($_POST['password_baru'], PASSWORD_DEFAULT);
    $ulangi_password_baru = $_POST['ulangi_password_baru'];

    if ($_POST['password_baru'] != $ulangi_password_baru) {
        $pesan_error = "Password baru tidak cocok!";
    } else {
        // Update password di database
        $query = mysqli_query($connection, "UPDATE pegawai SET password = '$password_baru' WHERE id = '$id'");

        if ($query) {
            echo "<script>
                alert('Password berhasil diubah, silahkan login kembali');
                window.location.href = '../../auth/logout.php';
            </script>";
        } else {
            $pesan_error = "Gagal mengubah password, coba lagi.";
        }
    }
}
?>

<div class="page-body">
  <div class="container-xl">
    <div class="row row-cards">
      <div class="col-md-6 mx-auto">
        <form action="" method="POST" class="card">
          <div class="card-header">
            <h3 class="card-title">Form Ubah Password</h3>
          </div>
          <div class="card-body">
            
            <?php if (isset($pesan_error)): ?>
                <div class="alert alert-danger"><?= $pesan_error ?></div>
            <?php endif; ?>

            <div class="mb-3">
              <label class="form-label required">Password Baru</label>
              <input type="password" name="password_baru" class="form-control" placeholder="Masukkan password baru" required>
            </div>

            <div class="mb-3">
              <label class="form-label required">Ulangi Password Baru</label>
              <input type="password" name="ulangi_password_baru" class="form-control" placeholder="Ulangi password baru" required>
            </div>

          </div>
          <div class="card-footer text-end">
            <a href="profil.php" class="btn btn-link">Batal</a>
            <button type="submit" name="update" class="btn btn-primary">Simpan Perubahan</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?php include_once("../layout/footer.php"); ?>