<?php
session_start();
require_once('../../config.php');

if(!isset($_SESSION["login"])) {
    header("Location: ../../auth/login.php?pesan=belum_login");
    exit;
} else if ($_SESSION["role"] != 'pegawai') {
    header("Location: ../../auth/login.php?pesan=Akses_Ditolak");
    exit;
}

$judul = "Rekap Presensi Saya";
include('../layout/header.php');

$id_pegawai = $_SESSION['id'];

// Filter Bulan dan Tahun (Default ke bulan & tahun sekarang)
$bulan_filter = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
$tahun_filter = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');

// Query mengambil data presensi milik pegawai yang sedang login berdasarkan filter
$query = mysqli_query($connection, "SELECT * FROM presensi 
    WHERE id_pegawai = '$id_pegawai' 
    AND MONTH(tanggal_masuk) = '$bulan_filter' 
    AND YEAR(tanggal_masuk) = '$tahun_filter'
    ORDER BY tanggal_masuk DESC");
?>

<div class="page-body">
    <div class="container-xl">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Riwayat Presensi: <?= date('F Y', strtotime("$tahun_filter-$bulan_filter-01")) ?></h3>
                <div class="card-actions">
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
                        <button type="submit" class="btn btn-primary">Filter</button>
                    </form>
                </div>
            </div>
            
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Jam Masuk</th>
                            <th>Jam Keluar</th>
                            <th>Total Jam Kerja</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1; 
                        while($row = mysqli_fetch_array($query)) : 
                            // Hitung Selisih Jam Kerja
                            $jam_masuk = new DateTime($row['jam_masuk']);
                            $jam_keluar = ($row['jam_keluar'] != '00:00:00' && $row['jam_keluar'] != NULL) ? new DateTime($row['jam_keluar']) : null;
                            
                            $durasi = "-";
                            if($jam_keluar) {
                                $interval = $jam_masuk->diff($jam_keluar);
                                $durasi = $interval->format('%h Jam %i Menit');
                            }
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= date('d-m-Y', strtotime($row['tanggal_masuk'])) ?></td>
                            <td><span class="badge bg-green-lt"><?= $row['jam_masuk'] ?></span></td>
                            <td>
                                <?php if($row['jam_keluar'] == '00:00:00' || $row['jam_keluar'] == NULL) : ?>
                                    <span class="badge bg-red-lt">Belum Absen</span>
                                <?php else : ?>
                                    <span class="badge bg-blue-lt"><?= $row['jam_keluar'] ?></span>
                                <?php endif; ?>
                            </td>
                            <td><?= $durasi ?></td>
                            <td>
                                <span class="badge bg-success">Hadir</span>
                            </td>
                        </tr>
                        <?php endwhile; 
                        if(mysqli_num_rows($query) == 0) echo "<tr><td colspan='6' class='text-center'>Data presensi tidak ditemukan pada periode ini.</td></tr>"; 
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include('../layout/footer.php'); ?>