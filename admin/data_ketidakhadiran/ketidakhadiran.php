<?php
session_start();
require_once('../../config.php');
$judul = "Data Ketidakhadiran";
include('../layout/header.php');

// Query untuk mengambil data ketidakhadiran dan nama pegawai
$query = mysqli_query($connection, "SELECT ketidakhadiran.*, pegawai.nama 
    FROM ketidakhadiran 
    JOIN pegawai ON ketidakhadiran.id_pegawai = pegawai.id 
    ORDER BY ketidakhadiran.id DESC");
?>

<div class="page-body">
    <div class="container-xl">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Daftar Izin / Sakit / Cuti</h3>
            </div>
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Nama Pegawai</th>
                            <th>Keterangan</th>
                            <th>Deskripsi</th>
                            <th class="text-center">Lampiran</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while($row = mysqli_fetch_array($query)) : ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= date('d-m-Y', strtotime($row['tanggal'])) ?></td>
                            <td><strong><?= $row['nama'] ?></strong></td>
                            <td>
                                <?php if($row['keterangan'] == 'Sakit') : ?>
                                    <span class="badge bg-red-lt">Sakit</span>
                                <?php elseif($row['keterangan'] == 'Izin') : ?>
                                    <span class="badge bg-yellow-lt">Izin</span>
                                <?php else : ?>
                                    <span class="badge bg-blue-lt">Cuti</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-muted"><?= $row['deskripsi'] ?></td>
                            <td class="text-center">
                                <a href="<?= base_url('assets/file_ketidakhadiran/'.$row['file']) ?>" target="_blank" class="btn btn-sm btn-outline-info">
                                    Lihat File
                                </a>
                            </td>
                            <td>
    <?php if($row['status'] == 'PENDING') : ?>
        <a href="setujui.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-success">Setujui</a>
        <a href="tolak.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger">Tolak</a>
    <?php else : ?>
        <span class="badge <?= $row['status'] == 'APPROVE' ? 'bg-success' : 'bg-danger' ?>">
            <?= ($row['status'] == 'APPROVE') ? 'Disetujui' : 'Ditolak' ?>
        </span>
    <?php endif; ?>
</td>
                        </tr>
                        <?php endwhile; if(mysqli_num_rows($query) == 0) echo "<tr><td colspan='7' class='text-center'>Tidak ada data ketidakhadiran.</td></tr>"; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include('../layout/footer.php'); ?>