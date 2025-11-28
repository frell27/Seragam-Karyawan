<?php
session_start();

// Check admin authentication
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

$page_title = 'Data Seragam - Admin';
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
                        <a class="nav-link active" href="seragam.php">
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
                    <i class="fas fa-tshirt me-2"></i>Data Seragam
                </h2>
                <button class="btn btn-light" data-bs-toggle="modal" data-bs-target="#addModal">
                    <i class="fas fa-plus me-2"></i>Tambah Seragam
                </button>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover" id="seragamTable">
                            <thead>
                                <tr>
                                    <th>Nama Seragam</th>
                                    <th>Ukuran</th>
                                    <th>Stok</th>
                                    <th>Kode Barcode</th>
                                    <th>Deskripsi</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="tableBody">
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

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Seragam Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="addForm">
                    <div class="mb-3">
                        <label class="form-label">Nama Seragam</label>
                        <input type="text" class="form-control" name="nama_seragam" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ukuran</label>
                        <select class="form-select" name="ukuran" required>
                            <option value="">Pilih Ukuran</option>
                            <option value="S">S</option>
                            <option value="M">M</option>
                            <option value="L">L</option>
                            <option value="XL">XL</option>
                            <option value="XXL">XXL</option>
                            <option value="XXXL">XXXL</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" class="form-control" name="stok" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kode Barcode (Opsional)</label>
                        <input type="text" class="form-control" name="kode_barcode">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi (Opsional)</label>
                        <textarea class="form-control" name="deskripsi" rows="3"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" onclick="addSeragam()">Simpan</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Seragam</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="editForm">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="mb-3">
                        <label class="form-label">Nama Seragam</label>
                        <input type="text" class="form-control" name="nama_seragam" id="edit_nama" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ukuran</label>
                        <select class="form-select" name="ukuran" id="edit_ukuran" required>
                            <option value="S">S</option>
                            <option value="M">M</option>
                            <option value="L">L</option>
                            <option value="XL">XL</option>
                            <option value="XXL">XXL</option>
                            <option value="XXXL">XXXL</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" class="form-control" name="stok" id="edit_stok" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kode Barcode (Opsional)</label>
                        <input type="text" class="form-control" name="kode_barcode" id="edit_kode">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi (Opsional)</label>
                        <textarea class="form-control" name="deskripsi" id="edit_deskripsi" rows="3"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" onclick="updateSeragam()">Update</button>
            </div>
        </div>
    </div>
</div>

<script>
// Load seragam data
async function loadData() {
    try {
        const response = await fetch('../../api/admin/seragam.php');
        const result = await response.json();

        if(result.success) {
            const tbody = document.getElementById('tableBody');
            tbody.innerHTML = '';

            if(result.data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" class="text-center">Tidak ada data</td></tr>';
                return;
            }

            result.data.forEach(row => {
                const tr = document.createElement('tr');
                const stokClass = row.stok > 0 ? 'bg-success' : 'bg-danger';
                tr.innerHTML = `
                    <td>${row.nama_seragam}</td>
                    <td><span class="badge bg-primary">${row.ukuran}</span></td>
                    <td><span class="badge ${stokClass}">${row.stok}</span></td>
                    <td>${row.kode_barcode || '-'}</td>
                    <td>${row.deskripsi || '-'}</td>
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

async function addSeragam() {
    const form = document.getElementById('addForm');
    const formData = new FormData(form);
    const data = Object.fromEntries(formData);

    try {
        const response = await fetch('../../api/admin/seragam.php', {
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
    document.getElementById('edit_nama').value = data.nama_seragam;
    document.getElementById('edit_ukuran').value = data.ukuran;
    document.getElementById('edit_stok').value = data.stok;
    document.getElementById('edit_kode').value = data.kode_barcode || '';
    document.getElementById('edit_deskripsi').value = data.deskripsi || '';
    new bootstrap.Modal(document.getElementById('editModal')).show();
}

async function updateSeragam() {
    const form = document.getElementById('editForm');
    const formData = new FormData(form);
    const data = Object.fromEntries(formData);

    try {
        const response = await fetch('../../api/admin/seragam.php', {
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
        title: 'Hapus Seragam?',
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
            const response = await fetch('../../api/admin/seragam.php', {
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

window.onload = loadData;
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
