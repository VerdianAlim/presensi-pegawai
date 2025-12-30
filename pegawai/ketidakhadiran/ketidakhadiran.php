<?php
session_start();
require_once('../../config.php');
$judul = "Ketidakhadiran";
include('../layout/header.php');

$id_pegawai = $_SESSION['id'];

// Query mengambil riwayat ketidakhadiran milik pegawai yang sedang login
$query = mysqli_query($connection, "SELECT * FROM ketidakhadiran WHERE id_pegawai = '$id_pegawai' ORDER BY id DESC");
?>

<div class="page-body">
    <div class="container-xl">
        <div class="row row-cards">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Form Pengajuan</h3>
                    </div>
                    <div class="card-body">
                        <form action="proses_ketidakhadiran.php" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="id_pegawai" value="<?= $id_pegawai ?>">
                            <div class="mb-3">
                                <label class="form-label">Jenis Keterangan</label>
                                <select name="keterangan" class="form-select" required>
                                    <option value="">-- Pilih --</option>
                                    <option value="Izin">Izin</option>
                                    <option value="Sakit">Sakit</option>
                                    <option value="Cuti">Cuti</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tanggal</label>
                                <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d') ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Deskripsi / Alasan</label>
                                <textarea name="deskripsi" class="form-control" rows="3" placeholder="Contoh: Sakit demam tinggi" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Bukti (Gambar/PDF)</label>
                                <input type="file" name="file" class="form-control" required>
                            </div>
                            <div class="form-footer">
                                <button type="submit" name="submit" class="btn btn-primary w-100">Kirim Pengajuan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Riwayat Pengajuan Anda</h3>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Jenis</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($row = mysqli_fetch_array($query)) : ?>
                                <tr>
                                    <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                                    <td><?= $row['keterangan'] ?></td>
                                    <td>
                                        <?php if($row['status'] == 'PENDING') : ?>
                                            <span class="badge bg-warning">Menunggu</span>
                                        <?php elseif($row['status'] == 'APPROVE') : ?>
                                            <span class="badge bg-success">Disetujui</span>
                                        <?php else : ?>
                                            <span class="badge bg-danger">Ditolak</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="<?= base_url('assets/file_ketidakhadiran/'.$row['file']) ?>" target="_blank" class="btn btn-sm">Lihat File</a>
                                    </td>
                                </tr>
                                <?php endwhile; if(mysqli_num_rows($query) == 0) echo "<tr><td colspan='4' class='text-center'>Belum ada riwayat.</td></tr>"; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('../layout/footer.php'); ?>