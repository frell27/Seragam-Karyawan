<?php
session_start();

// Check authentication
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'karyawan') {
    header('Location: ../auth/login.php');
    exit;
}

$page_title = 'Scan Barcode - Karyawan';
include __DIR__ . '/../layouts/header.php';
?>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">
            <i class="fas fa-qrcode me-2"></i>Sistem Pengambilan Seragam
        </a>
        <div class="d-flex align-items-center">
            <span class="text-white me-3">
                <i class="fas fa-user me-2"></i><?php echo $_SESSION['username']; ?>
            </span>
            <button class="btn btn-light btn-sm" onclick="logoutUser()">
                <i class="fas fa-sign-out-alt me-1"></i>Logout
            </button>
        </div>
    </div>
</nav>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <i class="fas fa-barcode fa-4x text-primary mb-3"></i>
                        <h3 class="fw-bold">Scan Barcode Karyawan</h3>
                        <p class="text-muted">Arahkan kamera ke barcode yang berisi kode karyawan Anda</p>
                    </div>

                    <div class="scanner-container mb-4">
                        <div id="reader"></div>
                    </div>

                    <div class="text-center">
                        <p class="text-muted mb-2">Atau masukkan kode manual:</p>
                        <div class="input-group mb-3">
                            <input type="text" class="form-control" id="manualCode" placeholder="Contoh: KRY001">
                            <button class="btn btn-primary" onclick="scanManual()">
                                <i class="fas fa-search me-2"></i>Cari
                            </button>
                        </div>
                    </div>

                    <div id="resultContainer" class="mt-4" style="display: none;">
                        <div class="alert alert-info">
                            <h5 class="alert-heading">Data Karyawan:</h5>
                            <hr>
                            <p class="mb-1"><strong>Kode Karyawan:</strong> <span id="resKode"></span></p>
                            <p class="mb-1"><strong>Nama:</strong> <span id="resNama"></span></p>
                            <p class="mb-1"><strong>NIK:</strong> <span id="resNik"></span></p>
                            <p class="mb-1"><strong>Divisi:</strong> <span id="resDivisi"></span></p>
                            <p class="mb-1"><strong>Ukuran Seragam:</strong> <span id="resUkuran"></span></p>
                            <p class="mb-1">
                                <strong>Status Seragam:</strong> 
                                <span id="resStatus" class="badge"></span>
                            </p>
                            <hr>
                            <button id="btnAmbil" class="btn btn-success w-100" onclick="ambilSeragam()">
                                <i class="fas fa-check-circle me-2"></i>Ambil Seragam
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Html5Qrcode Library -->
<script src="https://unpkg.com/html5-qrcode"></script>

<script>
const apiBasePath = (() => {
    const segments = window.location.pathname.split('/').filter(Boolean);
    const projectSegments = segments.length > 3 ? segments.slice(0, segments.length - 3) : [];
    const projectBase = projectSegments.length ? `/${projectSegments.join('/')}` : '';
    return `${window.location.origin}${projectBase}/api`;
})();

let karyawanData = null;
let html5QrCode = null;

async function postJson(endpoint, payload) {
    const response = await fetch(`${apiBasePath}/${endpoint}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        credentials: 'same-origin',
        body: JSON.stringify(payload)
    });

    const raw = await response.text();
    try {
        return JSON.parse(raw);
    } catch (err) {
        console.error(`Respons ${endpoint} bukan JSON:`, raw);
        throw new Error('INVALID_JSON');
    }
}

// Initialize scanner
function initScanner() {
    html5QrCode = new Html5Qrcode("reader");
    html5QrCode.start(
        { facingMode: "environment" },
        {
            fps: 10,
            qrbox: { width: 250, height: 250 }
        },
        onScanSuccess,
        onScanError
    ).catch(err => {
        console.error("Camera error:", err);
        let textMessage = 'Gunakan input manual untuk memasukkan kode karyawan.';
        if(err && err.name === 'NotAllowedError') {
            textMessage = 'Izin kamera ditolak. Klik ikon kamera di address bar dan pilih Allow/Izinkan, lalu reload halaman.';
        }
        Swal.fire({
            icon: 'warning',
            title: 'Kamera Tidak Tersedia',
            text: textMessage
        });
    });
}

function onScanSuccess(decodedText, decodedResult) {
    if(html5QrCode) {
        html5QrCode.stop();
    }
    searchKaryawan(decodedText);
}

function onScanError(errorMessage) {
    // Handle scan error silently
}

async function searchKaryawan(kode) {
    try {
        const result = await postJson('scan_barcode.php', { kode_karyawan: kode });

        if(result.success) {
            karyawanData = result.data;
            displayResult(result.data);
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Tidak Ditemukan!',
                text: result.message
            }).then(() => {
                if(html5QrCode && !html5QrCode.isScanning) {
                    initScanner();
                }
            });
        }
    } catch(error) {
        console.error('scanBarcode request failed:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: 'Terjadi kesalahan sistem! Periksa console browser untuk detail.'
        });
    }
}

function displayResult(data) {
    const container = document.getElementById('resultContainer');
    if(!container) {
        console.error('resultContainer tidak ditemukan di DOM.');
        return;
    }

    const statusBadgeClass = data.status_seragam === 'SUDAH AMBIL' ? 'bg-success' : 'bg-warning';
    const ambilButton = data.status_seragam === 'SUDAH AMBIL'
        ? ''
        : `<button id="btnAmbil" class="btn btn-success w-100 mt-3" onclick="ambilSeragam()">
                <i class="fas fa-check-circle me-2"></i>Ambil Seragam
           </button>`;

    container.innerHTML = `
        <div class="alert alert-info">
            <h5 class="alert-heading">Data Karyawan:</h5>
            <hr>
            <p class="mb-1"><strong>Kode Karyawan:</strong> ${data.kode_karyawan}</p>
            <p class="mb-1"><strong>Nama:</strong> ${data.nama}</p>
            <p class="mb-1"><strong>NIK:</strong> ${data.nik}</p>
            <p class="mb-1"><strong>Divisi:</strong> ${data.divisi}</p>
            <p class="mb-1"><strong>Ukuran Seragam:</strong> ${data.ukuran_seragam}</p>
            <p class="mb-1">
                <strong>Status Seragam:</strong> 
                <span class="badge ${statusBadgeClass}">${data.status_seragam}</span>
            </p>
            ${ambilButton}
        </div>
    `;

    container.style.display = 'block';
}

async function ambilSeragam() {
    if(!karyawanData) {
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: 'Data karyawan tidak ditemukan!'
        });
        return;
    }

    try {
        const result = await postJson('ambil_seragam.php', { karyawan_id: karyawanData.id });

        if(result.success) {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                html: `${result.message}<br><br>
                       <strong>Seragam:</strong> ${result.data.nama_seragam}<br>
                       <strong>Ukuran:</strong> ${result.data.ukuran}`,
                confirmButtonText: 'OK'
            }).then(() => {
                window.location.href = 'success.php';
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: result.message
            });
        }
    } catch(error) {
        console.error('ambilSeragam request failed:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: 'Terjadi kesalahan sistem! Periksa console browser untuk detail.'
        });
    }
}

function scanManual() {
    const kode = document.getElementById('manualCode').value.trim();
    if(kode) {
        searchKaryawan(kode);
    } else {
        Swal.fire({
            icon: 'warning',
            title: 'Peringatan!',
            text: 'Masukkan kode karyawan terlebih dahulu!'
        });
    }
}

async function logoutUser() {
    const confirm = await Swal.fire({
        title: 'Logout?',
        text: 'Yakin ingin logout dari sesi ini?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Logout',
        cancelButtonText: 'Batal'
    });

    if(!confirm.isConfirmed) return;

    try {
        const result = await postJson('auth/logout.php', {});
        if(result.success) {
            Swal.fire({
                icon: 'success',
                title: 'Logout Berhasil',
                text: 'Anda akan dialihkan ke halaman login.',
                timer: 1500,
                showConfirmButton: false
            }).then(() => {
                window.location.href = '../auth/login.php';
            });
        } else {
            Swal.fire('Gagal!', result.message, 'error');
        }
    } catch(error) {
        console.error('Logout gagal:', error);
        Swal.fire('Error!', 'Tidak dapat logout saat ini.', 'error');
    }
}

// Initialize scanner on page load
window.onload = function() {
    initScanner();
};
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
