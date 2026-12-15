<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';
checkRole('admin');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    try {
        if ($action == 'tambah') {
            $kode_jurusan = htmlspecialchars($_POST['kode_jurusan']);
            $nama_jurusan = htmlspecialchars($_POST['nama_jurusan']);
            
            $stmt = $pdo->prepare("INSERT INTO jurusan (kode_jurusan, nama_jurusan) VALUES (?, ?)");
            $stmt->execute([$kode_jurusan, $nama_jurusan]);
            header('Location: index.php?success=' . urlencode('Data jurusan berhasil ditambahkan'));
            exit;
        } elseif ($action == 'edit') {
            $id = $_POST['id'];
            $kode_jurusan = htmlspecialchars($_POST['kode_jurusan']);
            $nama_jurusan = htmlspecialchars($_POST['nama_jurusan']);
            
            $stmt = $pdo->prepare("UPDATE jurusan SET kode_jurusan = ?, nama_jurusan = ? WHERE id = ?");
            $stmt->execute([$kode_jurusan, $nama_jurusan, $id]);
            header('Location: index.php?success=' . urlencode('Data jurusan berhasil diperbarui'));
            exit;
        }
    } catch (PDOException $e) {
        header('Location: index.php?error=' . urlencode('Gagal memproses data: ' . $e->getMessage()));
        exit;
    }
}

if (isset($_GET['action']) && $_GET['action'] == 'hapus' && isset($_GET['id'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM jurusan WHERE id = ?");
        $stmt->execute([$_GET['id']]);
        header('Location: index.php?success=' . urlencode('Data jurusan berhasil dihapus'));
        exit;
    } catch (PDOException $e) {
        header('Location: index.php?error=' . urlencode('Gagal menghapus data: ' . $e->getMessage()));
        exit;
    }
}

$stmt = $pdo->query("SELECT * FROM jurusan ORDER BY nama_jurusan ASC");
$jurusanList = $stmt->fetchAll();

include '../../includes/header.php';
?>

<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="text-dark"><i class="fas fa-layer-group"></i> Data Jurusan</h4>
        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="fas fa-plus"></i> Tambah Jurusan
        </button>
    </div>

    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle table-row-dashed fs-6 gy-5 init-datatable">
                    <thead class="table-light">
                        <tr class="text-start text-gray-800 fw-bolder fs-7 text-uppercase gs-0">
                            <th width="5%" class="text-center">No</th>
                            <th width="20%">Kode Jurusan</th>
                            <th>Nama Jurusan</th>
                            <th width="15%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($jurusanList) > 0): ?>
                            <?php foreach ($jurusanList as $index => $j): ?>
                                <tr>
                                    <td class="text-center"><?= $index + 1 ?></td>
                                    <td><?= htmlspecialchars($j['kode_jurusan']) ?></td>
                                    <td><?= htmlspecialchars($j['nama_jurusan']) ?></td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-warning text-white" onclick="editData('<?= $j['id'] ?>', '<?= htmlspecialchars($j['kode_jurusan'], ENT_QUOTES) ?>', '<?= htmlspecialchars($j['nama_jurusan'], ENT_QUOTES) ?>')">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger" onclick="confirmDelete('index.php?action=hapus&id=<?= $j['id'] ?>')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center">Tidak ada data jurusan.</td>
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
                <h5 class="modal-title">Tambah Jurusan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="post">
                <input type="hidden" name="action" value="tambah">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Kode Jurusan</label>
                        <input type="text" name="kode_jurusan" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Jurusan</label>
                        <input type="text" name="nama_jurusan" class="form-control form-control-sm" required>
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
                <h5 class="modal-title">Edit Jurusan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="post">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="edit_id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Kode Jurusan</label>
                        <input type="text" name="kode_jurusan" id="edit_kode_jurusan" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Jurusan</label>
                        <input type="text" name="nama_jurusan" id="edit_nama_jurusan" class="form-control form-control-sm" required>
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
function editData(id, kode_jurusan, nama_jurusan) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_kode_jurusan').value = kode_jurusan;
    document.getElementById('edit_nama_jurusan').value = nama_jurusan;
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




