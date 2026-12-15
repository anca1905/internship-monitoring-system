<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';
checkRole('admin');


$conn = $pdo;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];
        
        if ($action === 'tambah') {
            $nama_perusahaan = htmlspecialchars($_POST['nama_perusahaan']);
            $alamat = htmlspecialchars($_POST['alamat']);
            $kota = htmlspecialchars($_POST['kota']);
            $pembimbing_lapangan = htmlspecialchars($_POST['pembimbing_lapangan']);
            $jabatan = htmlspecialchars($_POST['jabatan']);
            $no_hp = htmlspecialchars($_POST['no_hp']);
            $email = htmlspecialchars($_POST['email']);
            $deskripsi = htmlspecialchars($_POST['deskripsi']);
            
            $stmt = $conn->prepare("INSERT INTO tempat_pkl (nama_perusahaan, alamat, kota, pembimbing_lapangan, jabatan, no_hp, email, deskripsi) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            if ($stmt->execute([$nama_perusahaan, $alamat, $kota, $pembimbing_lapangan, $jabatan, $no_hp, $email, $deskripsi])) {
                header("Location: index.php?success=1");
                exit();
            } else {
                header("Location: index.php?error=1");
                exit();
            }
        } elseif ($action === 'edit') {
            $id = $_POST['id'];
            $nama_perusahaan = htmlspecialchars($_POST['nama_perusahaan']);
            $alamat = htmlspecialchars($_POST['alamat']);
            $kota = htmlspecialchars($_POST['kota']);
            $pembimbing_lapangan = htmlspecialchars($_POST['pembimbing_lapangan']);
            $jabatan = htmlspecialchars($_POST['jabatan']);
            $no_hp = htmlspecialchars($_POST['no_hp']);
            $email = htmlspecialchars($_POST['email']);
            $deskripsi = htmlspecialchars($_POST['deskripsi']);
            
            $stmt = $conn->prepare("UPDATE tempat_pkl SET nama_perusahaan=?, alamat=?, kota=?, pembimbing_lapangan=?, jabatan=?, no_hp=?, email=?, deskripsi=? WHERE id=?");
            if ($stmt->execute([$nama_perusahaan, $alamat, $kota, $pembimbing_lapangan, $jabatan, $no_hp, $email, $deskripsi, $id])) {
                header("Location: index.php?success=1");
                exit();
            } else {
                header("Location: index.php?error=1");
                exit();
            }
        }
    }
}

if (isset($_GET['action']) && $_GET['action'] === 'hapus') {
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $stmt = $conn->prepare("DELETE FROM tempat_pkl WHERE id=?");
        if ($stmt->execute([$id])) {
            header("Location: index.php?success=1");
            exit();
        } else {
            header("Location: index.php?error=1");
            exit();
        }
    }
}

$search_kota = isset($_GET['kota']) ? trim($_GET['kota']) : '';
$query = "SELECT * FROM tempat_pkl";
$params = [];
if (!empty($search_kota)) {
    $query .= " WHERE kota LIKE ?";
    $params[] = "%$search_kota%";
}
$query .= " ORDER BY nama_perusahaan ASC";

$stmt = $conn->prepare($query);
$stmt->execute($params);
$tempat_pkl = $stmt->fetchAll(PDO::FETCH_ASSOC);

include '../../includes/header.php';
?>

<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Data Tempat PKL</h2>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="fas fa-plus-circle"></i> Tambah Data
        </button>
    </div>

    <div class="card mb-4" style="border-radius: 3px;">
        <div class="card-body">
            <form method="GET" class="row g-3 mb-3">
                <div class="col-md-4">
                    <input type="text" name="kota" class="form-control" placeholder="Cari berdasarkan kota" value="<?= htmlspecialchars($search_kota) ?>">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-secondary">Cari</button>
                    <a href="index.php" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table align-middle table-row-dashed fs-6 gy-5 init-datatable">
                    <thead class="table-light">
                        <tr class="text-start text-gray-800 fw-bolder fs-7 text-uppercase gs-0">
                            <th>No</th>
                            <th>Nama Perusahaan</th>
                            <th>Kota</th>
                            <th>Alamat</th>
                            <th>Pembimbing Lapangan</th>
                            <th>Kontak</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($tempat_pkl) > 0): ?>
                            <?php $no = 1; foreach ($tempat_pkl as $row): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= htmlspecialchars($row['nama_perusahaan']) ?></td>
                                    <td><?= htmlspecialchars($row['kota']) ?></td>
                                    <td><?= htmlspecialchars($row['alamat']) ?></td>
                                    <td>
                                        <?= htmlspecialchars($row['pembimbing_lapangan']) ?><br>
                                        <small class="text-muted"><?= htmlspecialchars($row['jabatan']) ?></small>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($row['no_hp']) ?><br>
                                        <?= htmlspecialchars($row['email']) ?>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-warning" onclick='editData(<?= json_encode($row) ?>)'>
                                            Edit
                                        </button>
                                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete('index.php?action=hapus&id=<?= $row['id'] ?>')">
                                            Hapus
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center">Tidak ada data ditemukan.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content" style="border-radius: 3px;">
            <div class="modal-header" style="background:#343a40; color:white;">
                <h5 class="modal-title">Tambah Data Tempat PKL</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="post">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Nama Perusahaan</label>
                            <input type="text" name="nama_perusahaan" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Kota</label>
                            <input type="text" name="kota" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label>Alamat Lengkap</label>
                        <textarea name="alamat" class="form-control" rows="2" required></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Pembimbing Lapangan</label>
                            <input type="text" name="pembimbing_lapangan" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Jabatan</label>
                            <input type="text" name="jabatan" class="form-control">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>No. HP</label>
                            <input type="text" name="no_hp" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label>Deskripsi/Catatan</label>
                        <textarea name="deskripsi" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="action" value="tambah" class="btn btn-primary btn-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content" style="border-radius: 3px;">
            <div class="modal-header" style="background:#343a40; color:white;">
                <h5 class="modal-title">Edit Data Tempat PKL</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="post">
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Nama Perusahaan</label>
                            <input type="text" name="nama_perusahaan" id="edit_nama_perusahaan" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Kota</label>
                            <input type="text" name="kota" id="edit_kota" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label>Alamat Lengkap</label>
                        <textarea name="alamat" id="edit_alamat" class="form-control" rows="2" required></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Pembimbing Lapangan</label>
                            <input type="text" name="pembimbing_lapangan" id="edit_pembimbing_lapangan" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Jabatan</label>
                            <input type="text" name="jabatan" id="edit_jabatan" class="form-control">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>No. HP</label>
                            <input type="text" name="no_hp" id="edit_no_hp" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Email</label>
                            <input type="email" name="email" id="edit_email" class="form-control">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label>Deskripsi/Catatan</label>
                        <textarea name="deskripsi" id="edit_deskripsi" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="action" value="edit" class="btn btn-primary btn-sm">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>

<script>
function editData(data) {
    document.getElementById('edit_id').value = data.id;
    document.getElementById('edit_nama_perusahaan').value = data.nama_perusahaan;
    document.getElementById('edit_kota').value = data.kota;
    document.getElementById('edit_alamat').value = data.alamat;
    document.getElementById('edit_pembimbing_lapangan').value = data.pembimbing_lapangan;
    document.getElementById('edit_jabatan').value = data.jabatan;
    document.getElementById('edit_no_hp').value = data.no_hp;
    document.getElementById('edit_email').value = data.email;
    document.getElementById('edit_deskripsi').value = data.deskripsi;
    
    var modal = new bootstrap.Modal(document.getElementById('modalEdit'));
    modal.show();
}

function confirmDelete(url) {
    Swal.fire({
        title: 'Hapus Data?',
        text: 'Data yang dihapus tidak dapat dikembalikan!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = url;
        }
    });
}
</script>

<?php if (isset($_GET['success'])): ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil',
    text: 'Operasi berhasil dilakukan.',
    showConfirmButton: false,
    timer: 1500
}).then(() => {
    window.history.replaceState(null, null, window.location.pathname);
});
</script>
<?php endif; ?>

<?php if (isset($_GET['error'])): ?>
<script>
Swal.fire({
    icon: 'error',
    title: 'Gagal',
    text: 'Terjadi kesalahan saat memproses data.',
    showConfirmButton: true
}).then(() => {
    window.history.replaceState(null, null, window.location.pathname);
});
</script>
<?php endif; ?>



