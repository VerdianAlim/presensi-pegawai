<?php
session_start();
require_once('../../config.php');
$judul = "Register Wajah";
include('../layout/header.php');

$id_pegawai = $_SESSION['id'];
?>

<script src="../../assets/js/face-api.min.js"></script>

<div class="page-body">
    <div class="container-xl">
        <div class="card">
            <div class="card-body text-center">
                <h3 class="mb-3">Registrasi Wajah Pegawai</h3>
                <p class="text-muted">Pastikan wajah terlihat jelas dan berada di pencahayaan yang terang.</p>
                
                <div id="video-container" style="position: relative; width: 320px; height: 240px; margin: 0 auto; background: #000; border-radius: 10px; overflow: hidden;">
                    <video id="video" width="320" height="240" autoplay muted playsinline style="transform: scaleX(-1);"></video>
                    <canvas id="overlay" style="position: absolute; top: 0; left: 0; transform: scaleX(-1);"></canvas>
                </div>

                <div id="status" class="mt-3 text-info">Memuat AI...</div>
                
                <button id="btn-register" class="btn btn-success mt-3" disabled onclick="registerFace()">
                    Daftarkan Wajah Saya
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    const video = document.getElementById('video');
    const status = document.getElementById('status');
    const btn = document.getElementById('btn-register');
   const MODEL_URL = '../../assets/js/face-api/models';
    async function init() {
    try {
        status.innerText = "Sedang mengunduh otak AI...";
        await faceapi.nets.tinyFaceDetector.loadFromUri(MODEL_URL);
        await faceapi.nets.faceLandmark68Net.loadFromUri(MODEL_URL);
        await faceapi.nets.faceRecognitionNet.loadFromUri(MODEL_URL);
        
        const stream = await navigator.mediaDevices.getUserMedia({ video: {} });
        video.srcObject = stream;
        status.innerText = "AI Siap! Posisikan wajah Yang Mulia di tengah.";
        btn.disabled = false;
    } catch (err) {
        console.error(err);
        status.innerText = "Gagal memuat model AI. Periksa koneksi atau lokasi folder models.";
        status.classList.add('text-danger');
    }
}

    async function registerFace() {
        status.innerText = "Memproses... Jangan bergerak.";
        const detection = await faceapi.detectSingleFace(video, new faceapi.TinyFaceDetectorOptions())
                                      .withFaceLandmarks()
                                      .withFaceDescriptor();

        if (detection) {
            const descriptor = Array.from(detection.descriptor);
            
            // Kirim ke database menggunakan Fetch API
            fetch('simpan_register_wajah.php', { 
    method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    id_pegawai: <?= $id_pegawai ?>,
                    descriptor: descriptor
                })
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    alert("Registrasi Berhasil, Yang Mulia!");
                    window.location.href = "../home/home.php";
                }
            });
        } else {
            alert("Wajah tidak terdeteksi, coba lagi.");
        }
    }

    init();
</script>

<?php include('../layout/footer.php'); ?>