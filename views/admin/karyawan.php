<?php
session_start();

// Check admin authentication
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

$page_title = 'Data Karyawan - Admin';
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
                        <a class="nav-link active" href="karyawan.php">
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
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="text-white">
                    <i class="fas fa-users me-2"></i>Data Karyawan
                </h2>
                <button class="btn btn-light" data-bs-toggle="modal" data-bs-target="#addModal">
                    <i class="fas fa-plus me-2"></i>Tambah Karyawan
                </button>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover" id="karyawanTable">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Nama</th>
                                    <th>NIK</th>
                                    <th>Divisi</th>
                                    <th>Ukuran</th>
                                    <th>Status</th>
                                    <th>QR Code</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="tableBody">
                                <tr>
                                    <td colspan="8" class="text-center">Loading...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Karyawan Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="addForm">
                    <div class="mb-3">
                        <label class="form-label">Kode Karyawan</label>
                        <input type="text" class="form-control" name="kode_karyawan" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" name="nama" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">NIK</label>
                        <input type="text" class="form-control" name="nik" maxlength="16" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Divisi</label>
                        <select class="form-select" name="divisi" required>
                            <option value="">Pilih Divisi</option>
                            <option value="IT Department">IT Department</option>
                            <option value="HR Department">HR Department</option>
                            <option value="Finance">Finance</option>
                            <option value="Marketing">Marketing</option>
                            <option value="Operations">Operations</option>
                            <option value="Sales">Sales</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ukuran Seragam</label>
                        <select class="form-select" name="ukuran_seragam" required>
                            <option value="">Pilih Ukuran</option>
                            <option value="S">S</option>
                            <option value="M">M</option>
                            <option value="L">L</option>
                            <option value="XL">XL</option>
                            <option value="XXL">XXL</option>
                            <option value="XXXL">XXXL</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" onclick="addKaryawan()">Simpan</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Karyawan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="editForm">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" name="nama" id="edit_nama" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">NIK</label>
                        <input type="text" class="form-control" name="nik" id="edit_nik" maxlength="16" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Divisi</label>
                        <select class="form-select" name="divisi" id="edit_divisi" required>
                            <option value="IT Department">IT Department</option>
                            <option value="HR Department">HR Department</option>
                            <option value="Finance">Finance</option>
                            <option value="Marketing">Marketing</option>
                            <option value="Operations">Operations</option>
                            <option value="Sales">Sales</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ukuran Seragam</label>
                        <select class="form-select" name="ukuran_seragam" id="edit_ukuran" required>
                            <option value="S">S</option>
                            <option value="M">M</option>
                            <option value="L">L</option>
                            <option value="XL">XL</option>
                            <option value="XXL">XXL</option>
                            <option value="XXXL">XXXL</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status Seragam</label>
                        <select class="form-select" name="status_seragam" id="edit_status" required>
                            <option value="BELUM AMBIL">BELUM AMBIL</option>
                            <option value="SUDAH AMBIL">SUDAH AMBIL</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" onclick="updateKaryawan()">Update</button>
            </div>
        </div>
    </div>
</div>

<!-- QR Code Modal -->
<div class="modal fade" id="qrModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">QR Code Karyawan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <div id="qrCodeContainer" class="mb-3 d-flex justify-content-center"></div>
                <p class="mb-2"><strong>Kode:</strong> <span id="qrKode"></span></p>
                <p class="mb-0"><strong>Nama:</strong> <span id="qrNama"></span></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary" onclick="downloadQRCode()">
                    <i class="fas fa-download me-2"></i>Download QR Code
                </button>
            </div>
        </div>
    </div>
</div>

<!-- QRCode.js Library -->
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>

<script>
let currentQRData = null;

// Load karyawan data
async function loadData() {
    try {
        const response = await fetch('../../api/admin/karyawan.php');
        const result = await response.json();

        if(result.success) {
            const tbody = document.getElementById('tableBody');
            tbody.innerHTML = '';

            if(result.data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="8" class="text-center">Tidak ada data</td></tr>';
                return;
            }

            result.data.forEach(row => {
                const tr = document.createElement('tr');
                const statusClass = row.status_seragam === 'SUDAH AMBIL' ? 'bg-success' : 'bg-warning';
                tr.innerHTML = `
                    <td>${row.kode_karyawan}</td>
                    <td>${row.nama}</td>
                    <td>${row.nik}</td>
                    <td>${row.divisi}</td>
                    <td><span class="badge bg-primary">${row.ukuran_seragam}</span></td>
                    <td><span class="badge ${statusClass}">${row.status_seragam}</span></td>
                    <td>
                        <button class="btn btn-sm btn-info text-white" onclick='showQRCode(${JSON.stringify(row)})'>
                            <i class="fas fa-qrcode"></i> QR Code
                        </button>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-warning" onclick='editData(${JSON.stringify(row)})'>
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-danger" onclick="deleteData(${row.id})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                `;
                tbody.appendChild(tr);
            });
        }
    } catch(error) {
        console.error('Error:', error);
    }
}

// Show QR Code Modal
function showQRCode(data) {
    currentQRData = data;
    document.getElementById('qrKode').textContent = data.kode_karyawan;
    document.getElementById('qrNama').textContent = data.nama;
    // Clear previous QR code
    const container = document.getElementById('qrCodeContainer');
    container.innerHTML = '';
    // Generate new QR code
    new QRCode(container, {
        text: data.kode_karyawan,
        width: 256,
        height: 256,
        colorDark: "#000000",
        colorLight: "#ffffff",
        correctLevel: QRCode.CorrectLevel.H
    });
    // Show modal
    new bootstrap.Modal(document.getElementById('qrModal')).show();
}

// Download QR Code as PNG
function downloadQRCode() {
    if(!currentQRData) return;
    const qrCanvas = document.querySelector('#qrCodeContainer canvas');
    if(!qrCanvas) {
        Swal.fire('Error!', 'QR Code belum di-generate!', 'error');
        return;
    }
    // Convert canvas to blob
    qrCanvas.toBlob(function(blob) {
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `QR_${currentQRData.kode_karyawan}_${currentQRData.nama.replace(/\s+/g, '_')}.png`;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(url);
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'QR Code berhasil di-download!',
            timer: 2000,
            showConfirmButton: false
        });
    });
}

async function addKaryawan() {
    const form = document.getElementById('addForm');
    const formData = new FormData(form);
    const data = Object.fromEntries(formData);

    try {
        const response = await fetch('../../api/admin/karyawan.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        });

        const result = await response.json();

        if(result.success) {
            Swal.fire('Berhasil!', result.message, 'success');
            bootstrap.Modal.getInstance(document.getElementById('addModal')).hide();
            form.reset();
            loadData();
        } else {
            Swal.fire('Gagal!', result.message, 'error');
        }
    } catch(error) {
        Swal.fire('Error!', 'Terjadi kesalahan sistem!', 'error');
    }
}

function editData(data) {
    document.getElementById('edit_id').value = data.id;
    document.getElementById('edit_nama').value = data.nama;
    document.getElementById('edit_nik').value = data.nik;
    document.getElementById('edit_divisi').value = data.divisi;
    document.getElementById('edit_ukuran').value = data.ukuran_seragam;
    document.getElementById('edit_status').value = data.status_seragam;
    new bootstrap.Modal(document.getElementById('editModal')).show();
}

async function updateKaryawan() {
    const form = document.getElementById('editForm');
    const formData = new FormData(form);
    const data = Object.fromEntries(formData);

    try {
        const response = await fetch('../../api/admin/karyawan.php', {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        });

        const result = await response.json();

        if(result.success) {
            Swal.fire('Berhasil!', result.message, 'success');
            bootstrap.Modal.getInstance(document.getElementById('editModal')).hide();
            loadData();
        } else {
            Swal.fire('Gagal!', result.message, 'error');
        }
    } catch(error) {
        Swal.fire('Error!', 'Terjadi kesalahan sistem!', 'error');
    }
}

async function deleteData(id) {
    const confirm = await Swal.fire({
        title: 'Hapus Karyawan?',
        text: "Data yang dihapus tidak dapat dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    });

    if(confirm.isConfirmed) {
        try {
            const response = await fetch('../../api/admin/karyawan.php', {
                method: 'DELETE',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id: id })
            });

            const result = await response.json();

            if(result.success) {
                Swal.fire('Terhapus!', result.message, 'success');
                loadData();
            } else {
                Swal.fire('Gagal!', result.message, 'error');
            }
        } catch(error) {
            Swal.fire('Error!', 'Terjadi kesalahan sistem!', 'error');
        }
    }
}

window.onload = () => {
    loadData();
    setInterval(loadData, 5000);
};
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
