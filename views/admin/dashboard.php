<?php
session_start();

// Check admin authentication
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

$page_title = 'Dashboard Admin';
include __DIR__ . '/../layouts/header.php';
?>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">
            <i class="fas fa-tachometer-alt me-2"></i>Admin Dashboard
        </a>
        <div class="d-flex align-items-center">
            <span class="text-white me-3">
                <i class="fas fa-user-shield me-2"></i><?php echo $_SESSION['username']; ?>
            </span>
            <button class="btn btn-light btn-sm" onclick="logoutUser()">
                <i class="fas fa-sign-out-alt me-1"></i>Logout
            </button>
        </div>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-2 px-0 sidebar">
            <div class="py-3">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link active" href="dashboard.php">
                            <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="karyawan.php">
                            <i class="fas fa-users me-2"></i>Data Karyawan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="seragam.php">
                            <i class="fas fa-tshirt me-2"></i>Data Seragam
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="riwayat.php">
                            <i class="fas fa-history me-2"></i>Riwayat Pengambilan
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-10 py-4">
            <h2 class="mb-4 text-white">
                <i class="fas fa-chart-line me-2"></i>Dashboard Overview
            </h2>

            <!-- Stats Cards -->
            <div class="row mb-4" id="statsContainer">
                <div class="col-md-3 mb-3">
                    <div class="card stat-card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1">Total Karyawan</p>
                                    <h3 class="fw-bold mb-0" id="totalKaryawan">0</h3>
                                </div>
                                <i class="fas fa-users fa-2x text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="card stat-card" style="border-left-color: #06d6a0;">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1">Sudah Ambil</p>
                                    <h3 class="fw-bold mb-0 text-success" id="sudahAmbil">0</h3>
                                </div>
                                <i class="fas fa-check-circle fa-2x text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="card stat-card" style="border-left-color: #ffd60a;">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1">Belum Ambil</p>
                                    <h3 class="fw-bold mb-0 text-warning" id="belumAmbil">0</h3>
                                </div>
                                <i class="fas fa-clock fa-2x text-warning"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="card stat-card" style="border-left-color: #ef476f;">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-1">Total Stok</p>
                                    <h3 class="fw-bold mb-0" id="totalStok">0</h3>
                                </div>
                                <i class="fas fa-tshirt fa-2x text-danger"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Latest Activity -->
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-history me-2"></i>Aktivitas Terbaru
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover" id="latestActivityTable">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Kode Karyawan</th>
                                    <th>Nama Karyawan</th>
                                    <th>Divisi</th>
                                    <th>Seragam</th>
                                    <th>Ukuran</th>
                                </tr>
                            </thead>
                            <tbody id="activityTableBody">
                                <tr>
                                    <td colspan="6" class="text-center">Loading...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Load dashboard stats
async function loadStats() {
    try {
        const response = await fetch('../../api/admin/stats.php');
        const result = await response.json();

        if(result.success) {
            document.getElementById('totalKaryawan').textContent = result.data.total_karyawan;
            document.getElementById('sudahAmbil').textContent = result.data.sudah_ambil;
            document.getElementById('belumAmbil').textContent = result.data.belum_ambil;
            document.getElementById('totalStok').textContent = result.data.total_stok;
        }
    } catch(error) {
        console.error('Error loading stats:', error);
    }
}

// Load latest activity
async function loadLatestActivity() {
    try {
        const response = await fetch('../../api/admin/riwayat.php');
        const result = await response.json();

        if(result.success) {
            const tbody = document.getElementById('activityTableBody');
            tbody.innerHTML = '';

            if(result.data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" class="text-center">Tidak ada data</td></tr>';
                return;
            }

            result.data.slice(0, 10).forEach(row => {
                const tr = document.createElement('tr');
                const date = new Date(row.tanggal_ambil);
                tr.innerHTML = `
                    <td>${date.toLocaleDateString('id-ID')} ${date.toLocaleTimeString('id-ID')}</td>
                    <td>${row.kode_karyawan}</td>
                    <td>${row.nama}</td>
                    <td>${row.divisi}</td>
                    <td>${row.nama_seragam}</td>
                    <td><span class="badge bg-primary">${row.ukuran}</span></td>
                `;
                tbody.appendChild(tr);
            });
        }
    } catch(error) {
        console.error('Error loading activity:', error);
    }
}

// Auto-refresh every 5 seconds
setInterval(function() {
    loadStats();
    loadLatestActivity();
}, 5000);

// Initial load
window.onload = function() {
    loadStats();
    loadLatestActivity();
};
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
