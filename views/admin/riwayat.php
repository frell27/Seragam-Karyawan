<?php
session_start();

// Check admin authentication
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

$page_title = 'Riwayat Pengambilan - Admin';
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
                        <a class="nav-link" href="dashboard.php">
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
                        <a class="nav-link active" href="riwayat.php">
                            <i class="fas fa-history me-2"></i>Riwayat Pengambilan
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-10 py-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="text-white">
                    <i class="fas fa-history me-2"></i>Riwayat Pengambilan Seragam
                </h2>
                <div class="d-flex gap-2">
                    <button class="btn btn-success" onclick="exportExcel()">
                        <i class="fas fa-file-excel me-2"></i>Export Excel
                    </button>
                    <button class="btn btn-light" onclick="loadData()">
                        <i class="fas fa-sync-alt me-2"></i>Refresh
                    </button>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover" id="riwayatTable">
                            <thead>
                                <tr>
                                    <th>Tanggal & Waktu</th>
                                    <th>Kode Karyawan</th>
                                    <th>Nama Karyawan</th>
                                    <th>Divisi</th>
                                    <th>Nama Seragam</th>
                                    <th>Ukuran</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody id="tableBody">
                                <tr>
                                    <td colspan="7" class="text-center">Loading...</td>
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
// Load riwayat data
async function loadData() {
    try {
        const response = await fetch('../../api/admin/riwayat.php');
        const result = await response.json();

        if(result.success) {
            const tbody = document.getElementById('tableBody');
            tbody.innerHTML = '';

            if(result.data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="7" class="text-center">Tidak ada data</td></tr>';
                return;
            }

            result.data.forEach(row => {
                const tr = document.createElement('tr');
                const date = new Date(row.tanggal_ambil);
                tr.innerHTML = `
                    <td>${date.toLocaleDateString('id-ID')} ${date.toLocaleTimeString('id-ID')}</td>
                    <td>${row.kode_karyawan}</td>
                    <td>${row.nama}</td>
                    <td>${row.divisi}</td>
                    <td>${row.nama_seragam}</td>
                    <td><span class="badge bg-primary">${row.ukuran}</span></td>
                    <td>${row.keterangan || '-'}</td>
                `;
                tbody.appendChild(tr);
            });
        }
    } catch(error) {
        console.error('Error:', error);
    }
}

function exportExcel() {
    window.location.href = '../../api/admin/riwayat_export.php';
}

// Auto-refresh every 5 seconds
setInterval(loadData, 5000);

window.onload = loadData;
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
