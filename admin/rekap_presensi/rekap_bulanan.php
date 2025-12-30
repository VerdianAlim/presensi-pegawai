<?php
session_start();
require_once('../../config.php');
$judul = "Rekap Bulanan";
include('../layout/header.php');

$bulan_filter = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
$tahun_filter = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');

$query = mysqli_query($connection, "SELECT presensi.*, pegawai.nama, pegawai.jabatan 
    FROM presensi 
    JOIN pegawai ON presensi.id_pegawai = pegawai.id 
    WHERE MONTH(presensi.tanggal_masuk) = '$bulan_filter' 
    AND YEAR(presensi.tanggal_masuk) = '$tahun_filter'
    ORDER BY presensi.tanggal_masuk ASC");
?>

<div class="page-body">
    <div class="container-xl">
        <div class="card">
            <div class="card-header">
                <form method="GET" class="d-flex gap-2">
                    <select name="bulan" class="form-select w-auto">
                        <?php
                        $bulanArr = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
                        for($i=1; $i<=12; $i++) {
                            $m = sprintf('%02d', $i);
                            $selected = ($m == $bulan_filter) ? 'selected' : '';
                            echo "<option value='$m' $selected>".$bulanArr[$i-1]."</option>";
                        }
                        ?>
                    </select>
                    <select name="tahun" class="form-select w-auto">
                        <?php for($y=date('Y'); $y>=2023; $y--) {
                            $selected = ($y == $tahun_filter) ? 'selected' : '';
                            echo "<option value='$y' $selected>$y</option>";
                        } ?>
                    </select>
                    <button type="submit" class="btn btn-primary">Tampilkan</button>
                    <button type="button" onclick="window.print()" class="btn btn-outline-secondary">Cetak Laporan</button>
                </form>
            </div>
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Pegawai</th>
                            <th>Tanggal</th>
                            <th>Jam Masuk</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while($row = mysqli_fetch_array($query)) : ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td>
                                <div><?= $row['nama'] ?></div>
                                <div class="text-muted small"><?= $row['jabatan'] ?></div>
                            </td>
                            <td><?= date('d-m-Y', strtotime($row['tanggal_masuk'])) ?></td>
                            <td><?= $row['jam_masuk'] ?></td>
                            <td><span class="badge bg-blue-lt">HADIR</span></td>
                        </tr>
                        <?php endwhile; if(mysqli_num_rows($query) == 0) echo "<tr><td colspan='5' class='text-center'>Data tidak ditemukan untuk periode ini.</td></tr>"; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include('../layout/footer.php'); ?>