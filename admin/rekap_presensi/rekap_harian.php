<?php
session_start();
require_once('../../config.php');
$judul = "Rekap Harian";
include('../layout/header.php');

$tanggal_filter = isset($_GET['tanggal']) ? $_GET['tanggal'] : date('Y-m-d');

$query = mysqli_query($connection, "SELECT presensi.*, pegawai.nama, pegawai.jabatan 
    FROM presensi 
    JOIN pegawai ON presensi.id_pegawai = pegawai.id 
    WHERE presensi.tanggal_masuk = '$tanggal_filter' 
    ORDER BY presensi.jam_masuk DESC");
?>

<div class="page-body">
    <div class="container-xl">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Presensi Tanggal: <?= date('d-m-Y', strtotime($tanggal_filter)) ?></h3>
                <div class="card-actions">
                    <form method="GET" class="d-flex gap-2">
                        <input type="date" name="tanggal" class="form-control" value="<?= $tanggal_filter ?>">
                        <button type="submit" class="btn btn-primary">Filter</button>
                    </form>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Pegawai</th>
                            <th>Jabatan</th>
                            <th>Jam Masuk</th>
                            <th class="text-center">Foto Bukti</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while($row = mysqli_fetch_array($query)) : ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><strong><?= $row['nama'] ?></strong></td>
                            <td class="text-muted"><?= $row['jabatan'] ?></td>
                            <td><span class="badge bg-green text-white"><?= $row['jam_masuk'] ?></span></td>
                            <td class="text-center">
                                <img src="<?= base_url('assets/img/presensi/'.$row['foto_masuk']) ?>" 
                                     style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px; border: 1px solid #ddd;">
                            </td>
                        </tr>
                        <?php endwhile; if(mysqli_num_rows($query) == 0) echo "<tr><td colspan='5' class='text-center'>Tidak ada data kehadiran hari ini.</td></tr>"; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include('../layout/footer.php'); ?>