<?php
session_start();

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'karyawan') {
    header('Location: ../auth/login.php');
    exit;
}

$page_title = 'Berhasil - Pengambilan Seragam';
include __DIR__ . '/../layouts/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body p-5 text-center">
                    <div class="mb-4">
                        <i class="fas fa-check-circle fa-5x text-success mb-3"></i>
                        <h2 class="fw-bold text-success">Pengambilan Seragam Berhasil!</h2>
                        <p class="text-muted">Seragam Anda telah berhasil diambil dan dicatat dalam sistem.</p>
                    </div>

                    <div class="alert alert-success">
                        <p class="mb-0">
                            <i class="fas fa-info-circle me-2"></i>
                            Terima kasih telah mengambil seragam Anda. Jika ada pertanyaan, silakan hubungi bagian HRD.
                        </p>
                    </div>

                    <div class="d-grid gap-2 mt-4">
                        <a href="scan.php" class="btn btn-primary">
                            <i class="fas fa-qrcode me-2"></i>Scan Lagi
                        </a>
                        <button class="btn btn-outline-secondary" onclick="logoutUser()">
                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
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
        const response = await fetch('../../api/auth/logout.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            credentials: 'same-origin',
            body: JSON.stringify({})
        });

        const result = await response.json();

        if(result.success) {
            Swal.fire({
                icon: 'success',
                title: 'Logout Berhasil',
                text: 'Mengalihkan ke login...',
                timer: 1500,
                showConfirmButton: false
            }).then(() => {
                window.location.href = '../auth/login.php';
            });
        } else {
            Swal.fire('Gagal!', result.message, 'error');
        }
    } catch(error) {
        Swal.fire('Error!', 'Tidak dapat logout saat ini.', 'error');
    }
}
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>

