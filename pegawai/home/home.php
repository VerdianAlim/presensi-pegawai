<?php 
session_start();
require_once('../../config.php');
date_default_timezone_set('Asia/Jakarta');

if(!isset($_SESSION["login"])) {
    header("Location: ../../auth/login.php?pesan=belum_login");
    exit;
} else if ($_SESSION["role"] != 'pegawai') {
    header("Location: ../../auth/login.php?pesan=Akses_Ditolak");
    exit;
}

$judul = "Dashboard Pegawai";
include('../layout/header.php'); 

$id_pegawai = $_SESSION['id'];
$tanggal_hari_ini = date('Y-m-d');

// Ambil data descriptor wajah pegawai
$query_pegawai = mysqli_query($connection, "SELECT face_descriptor FROM pegawai WHERE id = '$id_pegawai'");
$data_pegawai = mysqli_fetch_array($query_pegawai);
$face_descriptor = $data_pegawai['face_descriptor'];

$cek_presensi = mysqli_query($connection, "SELECT * FROM presensi WHERE id_pegawai = '$id_pegawai' AND tanggal_masuk = '$tanggal_hari_ini'");
$jml_presensi = mysqli_num_rows($cek_presensi);
$data_presensi = mysqli_fetch_array($cek_presensi);
?>

<script src="../../assets/js/face-api.min.js"></script>
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700&display=swap" rel="stylesheet">

<style>
    /* Styling Jam Digital Modern */
    .clock-wrapper {
        background: #ffffff;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        border: 1px solid rgba(225, 225, 225, 0.5);
    }
    .digital-clock {
        font-family: 'Orbitron', sans-serif;
        font-size: 3rem;
        font-weight: 700;
        color: #206bc4;
        letter-spacing: 4px;
        margin: 10px 0;
    }
    .pulse-dot {
        height: 8px;
        width: 8px;
        background-color: #2fb344;
        border-radius: 50%;
        display: inline-block;
        animation: pulse-animation 2s infinite;
        margin-right: 8px;
    }
    @keyframes pulse-animation {
        0% { box-shadow: 0 0 0 0 rgba(47, 179, 68, 0.7); }
        70% { box-shadow: 0 0 0 10px rgba(47, 179, 68, 0); }
        100% { box-shadow: 0 0 0 0 rgba(47, 179, 68, 0); }
    }

    /* Styling Scanner */
    #video-container { 
        position: relative; 
        width: 320px; 
        height: 240px; 
        margin: 0 auto; 
        background: #000; 
        border-radius: 15px; 
        overflow: hidden; 
        display: none;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }
    video { width: 320px; height: 240px; transform: scaleX(-1); }
    canvas { position: absolute; top: 0; left: 0; transform: scaleX(-1); }
    #status-scan { font-weight: 600; margin-top: 15px; color: #626976; }
</style>

<div class="page-body">
    <div class="container-xl">
        <div class="row row-cards justify-content-center">
            
            <div class="col-md-5">
                <div class="clock-wrapper text-center">
                    <div class="h3 mb-1">Presensi Masuk</div>
                    <div class="text-muted mb-3"><span class="pulse-dot"></span><strong><?= date('d F Y') ?></strong></div>
                    
                    <div class="digital-clock" id="display-jam-masuk">00:00:00</div>
                    
                    <?php if ($jml_presensi === 0) : ?>
                        <div id="video-container" class="mb-3">
                            <video id="video" autoplay muted playsinline></video>
                            <canvas id="overlay"></canvas>
                        </div>

                        <?php if ($face_descriptor) : ?>
                            <button type="button" id="btn-start-scan" class="btn btn-primary btn-pill px-4 shadow-sm" onclick="startCamera()">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-scan-eye" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 8v-4a2 2 0 0 1 2 -2h4" /><path d="M4 16v4a2 2 0 0 0 2 2h4" /><path d="M14 2h4a2 2 0 0 1 2 2v4" /><path d="M14 22h4a2 2 0 0 0 2 -2v-4" /><path d="M7 12c.667 -2 2 -3 5 -3s4.333 1 5 3c-.667 2 -2 3 -5 3s-4.333 -1 -5 -3" /><path d="M12 12m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" /><path d="M12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" /></svg>
                                Mulai Scan Wajah
                            </button>
                            <div id="status-scan">Klik tombol untuk mulai</div>
                        <?php else : ?>
                            <div class="alert alert-warning">Wajah belum terdaftar.</div>
                            <a href="../presensi/register_face.php" class="btn btn-warning btn-pill">Daftarkan Wajah</a>
                        <?php endif; ?>

                        <form id="form-masuk" method="POST" action="../presensi/presensi_masuk.php">
                            <input type="hidden" name="foto" id="image-tag">
                            <input type="hidden" name="jam_masuk" id="input_jam_masuk">
                            <input type="hidden" name="tanggal_masuk" value="<?= date('Y-m-d') ?>">
                            <input type="hidden" name="id_pegawai" value="<?= $id_pegawai ?>">
                        </form>
                    <?php else : ?>
                        <div class="alert alert-success bg-success-lt border-0 mt-3">
                            <strong>Jam Masuk: <?= $data_presensi['jam_masuk'] ?></strong>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-md-5">
                <div class="clock-wrapper text-center">
                    <div class="h3 mb-1">Presensi Keluar</div>
                    <div class="text-muted mb-3"><strong><?= date('d F Y') ?></strong></div>
                    
                    <div class="digital-clock text-muted" style="opacity: 0.5;" id="display-jam-keluar">00:00:00</div>

                    <?php if ($jml_presensi === 0) : ?>
                        <div class="alert alert-warning border-2 border-dashed mt-3">Silahkan Masuk Terlebih Dahulu</div>
                    <?php elseif (isset($data_presensi['jam_keluar']) && $data_presensi['jam_keluar'] != '00:00:00' && $data_presensi['jam_keluar'] != NULL) : ?>
                        <div class="alert alert-danger bg-danger-lt border-0 mt-3">Anda Sudah Melakukan Presensi Keluar</div>
                    <?php else : ?>
                        <form method="POST" action="../presensi/presensi_keluar.php" class="mt-3">
                            <input type="hidden" name="id_presensi" value="<?= $data_presensi['id'] ?>">
                            <button type="submit" name="btn_keluar" class="btn btn-danger btn-pill px-5 shadow-sm">Keluar Sekarang</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    /* LOGIKA JAM REAL-TIME */
    function updateClock() {
        const waktu = new Date();
        const h = waktu.getHours().toString().padStart(2, '0');
        const m = waktu.getMinutes().toString().padStart(2, '0');
        const s = waktu.getSeconds().toString().padStart(2, '0');
        const timeStr = `${h}:${m}:${s}`;
        
        if (document.getElementById('display-jam-masuk')) document.getElementById('display-jam-masuk').innerText = timeStr;
        if (document.getElementById('display-jam-keluar')) document.getElementById('display-jam-keluar').innerText = timeStr;
        if (document.getElementById('input_jam_masuk')) document.getElementById('input_jam_masuk').value = timeStr;
    }
    setInterval(updateClock, 1000);
    updateClock();

    /* LOGIKA FACE API */
    <?php if ($jml_presensi === 0 && $face_descriptor) : ?>
    const video = document.getElementById('video');
    const statusScan = document.getElementById('status-scan');
    const videoContainer = document.getElementById('video-container');
    const btnStart = document.getElementById('btn-start-scan');
    const MODEL_URL = 'https://raw.githubusercontent.com/justadudewhohacks/face-api.js/master/weights';
    const dbDescriptor = <?= $face_descriptor ?>;

    async function startCamera() {
        statusScan.innerText = "Memuat AI...";
        btnStart.style.display = "none";
        videoContainer.style.display = "block";

        try {
            await Promise.all([
                faceapi.nets.tinyFaceDetector.loadFromUri(MODEL_URL),
                faceapi.nets.faceLandmark68Net.loadFromUri(MODEL_URL),
                faceapi.nets.faceRecognitionNet.loadFromUri(MODEL_URL)
            ]);
            
            const stream = await navigator.mediaDevices.getUserMedia({ video: {} });
            video.srcObject = stream;
            statusScan.innerText = "Mencari Wajah Yang Mulia...";
        } catch (err) {
            statusScan.innerText = "Error: Kamera tidak aktif.";
            btnStart.style.display = "inline-block";
        }
    }

    video.addEventListener('play', () => {
        const canvas = document.getElementById('overlay');
        const displaySize = { width: 320, height: 240 };
        faceapi.matchDimensions(canvas, displaySize);
        const labeledDescriptor = new faceapi.LabeledFaceDescriptors('pegawai', [new Float32Array(Object.values(dbDescriptor))]);
        const faceMatcher = new faceapi.FaceMatcher(labeledDescriptor, 0.4);

        const scanInterval = setInterval(async () => {
            if (!video || video.paused) return;
            const detections = await faceapi.detectSingleFace(video, new faceapi.TinyFaceDetectorOptions()).withFaceLandmarks().withFaceDescriptor();

            if (detections) {
                const resizedDetections = faceapi.resizeResults(detections, displaySize);
                canvas.getContext('2d').clearRect(0, 0, canvas.width, canvas.height);
                faceapi.draw.drawDetections(canvas, resizedDetections);
                const result = faceMatcher.findBestMatch(detections.descriptor);
                
                if (result.label !== 'unknown') {
                    clearInterval(scanInterval);
                    statusScan.innerText = "Wajah Cocok! Mengirim data...";
                    
                    const tempCanvas = document.createElement('canvas');
                    tempCanvas.width = video.videoWidth;
                    tempCanvas.height = video.videoHeight;
                    tempCanvas.getContext('2d').drawImage(video, 0, 0);
                    
                    document.getElementById('image-tag').value = tempCanvas.toDataURL('image/jpeg');
                    document.getElementById('form-masuk').submit();
                }
            }
        }, 500);
    });
    <?php endif; ?>
</script>

<?php include('../layout/footer.php'); ?>