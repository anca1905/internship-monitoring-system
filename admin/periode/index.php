<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';
checkRole('admin');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    try {
        if ($action == 'tambah') {
            $tahun_ajaran = htmlspecialchars($_POST['tahun_ajaran']);
            $tanggal_mulai = $_POST['tanggal_mulai'];
            $tanggal_selesai = $_POST['tanggal_selesai'];
            $status = $_POST['status'];
            
            $stmt = $pdo->prepare("INSERT INTO periode_pkl (tahun_ajaran, tanggal_mulai, tanggal_selesai, status) VALUES (?, ?, ?, ?)");
            $stmt->execute([$tahun_ajaran, $tanggal_mulai, $tanggal_selesai, $status]);
            header('Location: index.php?success=' . urlencode('Data periode berhasil ditambahkan'));
            exit;
        } elseif ($action == 'edit') {
            $id = $_POST['id'];
            $tahun_ajaran = htmlspecialchars($_POST['tahun_ajaran']);
            $tanggal_mulai = $_POST['tanggal_mulai'];
            $tanggal_selesai = $_POST['tanggal_selesai'];
            $status = $_POST['status'];
            
            $stmt = $pdo->prepare("UPDATE periode_pkl SET tahun_ajaran = ?, tanggal_mulai = ?, tanggal_selesai = ?, status = ? WHERE id = ?");
            $stmt->execute([$tahun_ajaran, $tanggal_mulai, $tanggal_selesai, $status, $id]);
            header('Location: index.php?success=' . urlencode('Data periode berhasil diperbarui'));
            exit;
        }
    } catch (PDOException $e) {
        header('Location: index.php?error=' . urlencode('Gagal memproses data: ' . $e->getMessage()));
        exit;
    }
}

if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    if ($action == 'hapus') {
        try {
            $stmt = $pdo->prepare("DELETE FROM periode_pkl WHERE id = ?");
            $stmt->execute([$_GET['id']]);
            header('Location: index.php?success=' . urlencode('Data periode berhasil dihapus'));
            exit;
        } catch (PDOException $e) {
            header('Location: index.php?error=' . urlencode('Gagal menghapus data: ' . $e->getMessage()));
            exit;
        }
    } elseif ($action == 'toggle_status') {
        try {
            $id = $_GET['id'];
            $new_status = $_GET['status'];
            $stmt = $pdo->prepare("UPDATE periode_pkl SET status = ? WHERE id = ?");
            $stmt->execute([$new_status, $id]);
            header('Location: index.php?success=' . urlencode('Status periode berhasil diubah'));
            exit;
        } catch (PDOException $e) {
            header('Location: index.php?error=' . urlencode('Gagal mengubah status: ' . $e->getMessage()));
            exit;
        }
    }
}

$stmt = $pdo->query("SELECT * FROM periode_pkl ORDER BY tahun_ajaran DESC, tanggal_mulai DESC");
$periodeList = $stmt->fetchAll();

include '../../includes/header.php';
?>

<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="text-dark"><i class="fas fa-calendar-alt"></i> Data Periode PKL</h4>
        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="fas fa-plus"></i> Tambah Periode
        </button>
    </div>

    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle table-row-dashed fs-6 gy-5 init-datatable">
                    <thead class="table-light">
                        <tr class="text-start text-gray-800 fw-bolder fs-7 text-uppercase gs-0">
                            <th width="5%" class="text-center">No</th>
                            <th>Tahun Ajaran</th>
                            <th>Tanggal Mulai</th>
                            <th>Tanggal Selesai</th>
                            <th class="text-center">Status</th>
                            <th width="15%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($periodeList) > 0): ?>
                            <?php foreach ($periodeList as $index => $p): ?>
                                <tr>
                                    <td class="text-center"><?= $index + 1 ?></td>
                                    <td><?= htmlspecialchars($p['tahun_ajaran']) ?></td>
                                    <td><?= htmlspecialchars($p['tanggal_mulai']) ?></td>
                                    <td><?= htmlspecialchars($p['tanggal_selesai']) ?></td>
                                    <td class="text-center">
                                        <?php if ($p['status'] == 'aktif'): ?>
                                            <span class="badge bg-success">Aktif</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Selesai</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($p['status'] == 'aktif'): ?>
                                            <a href="index.php?action=toggle_status&id=<?= $p['id'] ?>&status=selesai" class="btn btn-sm btn-secondary" title="Selesaikan">
                                                <i class="fas fa-ban"></i>
                                            </a>
                                        <?php else: ?>
                                            <a href="index.php?action=toggle_status&id=<?= $p['id'] ?>&status=aktif" class="btn btn-sm btn-success" title="Aktifkan">
                                                <i class="fas fa-check"></i>
                                            </a>
                                        <?php endif; ?>
                                        <button class="btn btn-sm btn-warning text-white" onclick="editData('<?= $p['id'] ?>', '<?= htmlspecialchars($p['tahun_ajaran'], ENT_QUOTES) ?>', '<?= $p['tanggal_mulai'] ?>', '<?= $p['tanggal_selesai'] ?>', '<?= $p['status'] ?>')" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger" onclick="confirmDelete('index.php?action=hapus&id=<?= $p['id'] ?>')" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">Tidak ada data periode.</td>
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
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="border-radius: 3px;">
            <div class="modal-header" style="background:#343a40; color:white;">
                <h5 class="modal-title">Tambah Periode</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="post">
                <input type="hidden" name="action" value="tambah">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Tahun Ajaran</label>
                        <input type="text" name="tahun_ajaran" class="form-control form-control-sm" placeholder="Contoh: 2023/2024" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal Mulai</label>
                        <input type="date" name="tanggal_mulai" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal Selesai</label>
                        <input type="date" name="tanggal_selesai" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select form-select-sm" required>
                            <option value="aktif">Aktif</option>
                            <option value="selesai">Selesai</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="border-radius: 3px;">
            <div class="modal-header" style="background:#343a40; color:white;">
                <h5 class="modal-title">Edit Periode</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="post">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="edit_id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Tahun Ajaran</label>
                        <input type="text" name="tahun_ajaran" id="edit_tahun_ajaran" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal Mulai</label>
                        <input type="date" name="tanggal_mulai" id="edit_tanggal_mulai" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal Selesai</label>
                        <input type="date" name="tanggal_selesai" id="edit_tanggal_selesai" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" id="edit_status" class="form-select form-select-sm" required>
                            <option value="aktif">Aktif</option>
                            <option value="selesai">Selesai</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editData(id, tahun_ajaran, tanggal_mulai, tanggal_selesai, status) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_tahun_ajaran').value = tahun_ajaran;
    document.getElementById('edit_tanggal_mulai').value = tanggal_mulai;
    document.getElementById('edit_tanggal_selesai').value = tanggal_selesai;
    document.getElementById('edit_status').value = status;
    new bootstrap.Modal(document.getElementById('modalEdit')).show();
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

<?php
if (isset($_GET['success'])) {
    echo "<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        text: '".htmlspecialchars($_GET['success'])."',
        showConfirmButton: false,
        timer: 1500
    }).then(() => { window.history.replaceState({}, document.title, 'index.php'); });
    </script>";
}
if (isset($_GET['error'])) {
    echo "<script>
    Swal.fire({
        icon: 'error',
        title: 'Gagal',
        text: '".htmlspecialchars($_GET['error'])."',
        showConfirmButton: true
    }).then(() => { window.history.replaceState({}, document.title, 'index.php'); });
    </script>";
}
?>

<?php include '../../includes/footer.php'; ?>




