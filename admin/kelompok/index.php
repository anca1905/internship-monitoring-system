<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';
checkRole('admin');


$conn = $pdo;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];
        
        if ($action === 'tambah') {
            $kode_kelompok = htmlspecialchars($_POST['kode_kelompok']);
            $periode_id = $_POST['periode_id'];
            $guru_id = $_POST['guru_id'];
            $tempat_id = $_POST['tempat_id'];
            $status = htmlspecialchars($_POST['status']);
            
            $stmt = $conn->prepare("INSERT INTO kelompok_pkl (kode_kelompok, periode_id, guru_id, tempat_id, status) VALUES (?, ?, ?, ?, ?)");
            if ($stmt->execute([$kode_kelompok, $periode_id, $guru_id, $tempat_id, $status])) {
                header("Location: index.php?success=1");
                exit();
            } else {
                header("Location: index.php?error=1");
                exit();
            }
        } elseif ($action === 'edit') {
            $id = $_POST['id'];
            $kode_kelompok = htmlspecialchars($_POST['kode_kelompok']);
            $periode_id = $_POST['periode_id'];
            $guru_id = $_POST['guru_id'];
            $tempat_id = $_POST['tempat_id'];
            $status = htmlspecialchars($_POST['status']);
            
            $stmt = $conn->prepare("UPDATE kelompok_pkl SET kode_kelompok=?, periode_id=?, guru_id=?, tempat_id=?, status=? WHERE id=?");
            if ($stmt->execute([$kode_kelompok, $periode_id, $guru_id, $tempat_id, $status, $id])) {
                header("Location: index.php?success=1");
                exit();
            } else {
                header("Location: index.php?error=1");
                exit();
            }
        }
    }
}

if (isset($_GET['action'])) {
    $action = $_GET['action'];
    if ($action === 'hapus' && isset($_GET['id'])) {
        $id = $_GET['id'];
        $stmt = $conn->prepare("DELETE FROM kelompok_pkl WHERE id=?");
        if ($stmt->execute([$id])) {
            header("Location: index.php?success=1");
            exit();
        } else {
            header("Location: index.php?error=1");
            exit();
        }
    } elseif ($action === 'toggle_status' && isset($_GET['id'])) {
        $id = $_GET['id'];
        $stmt = $conn->prepare("SELECT status FROM kelompok_pkl WHERE id=?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $new_status = ($row['status'] === 'Aktif') ? 'Selesai' : 'Aktif';
            $update = $conn->prepare("UPDATE kelompok_pkl SET status=? WHERE id=?");
            if ($update->execute([$new_status, $id])) {
                header("Location: index.php?success=1");
                exit();
            }
        }
        header("Location: index.php?error=1");
        exit();
    }
}

$periodes = $conn->query("SELECT id, tahun_ajaran FROM periode_pkl ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
$gurus = $conn->query("SELECT id, nama_guru, nip FROM guru ORDER BY nama_guru ASC")->fetchAll(PDO::FETCH_ASSOC);
$tempats = $conn->query("SELECT id, nama_perusahaan, kota FROM tempat_pkl ORDER BY nama_perusahaan ASC")->fetchAll(PDO::FETCH_ASSOC);

$query = "SELECT k.*, p.tahun_ajaran, g.nama_guru as nama_guru, t.nama_perusahaan, t.kota 
          FROM kelompok_pkl k
          JOIN periode_pkl p ON k.periode_id = p.id
          JOIN guru g ON k.guru_id = g.id
          JOIN tempat_pkl t ON k.tempat_id = t.id
          ORDER BY k.id DESC";
$kelompoks = $conn->query($query)->fetchAll(PDO::FETCH_ASSOC);

include '../../includes/header.php';
?>

<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Data Kelompok PKL</h2>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="fas fa-plus-circle"></i> Tambah Data
        </button>
    </div>

    <div class="card mb-4" style="border-radius: 3px;">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle table-row-dashed fs-6 gy-5 init-datatable">
                    <thead class="table-light">
                        <tr class="text-start text-gray-800 fw-bolder fs-7 text-uppercase gs-0">
                            <th>No</th>
                            <th>Kode Kelompok</th>
                            <th>Periode</th>
                            <th>Guru Pembimbing</th>
                            <th>Tempat PKL</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($kelompoks) > 0): ?>
                            <?php $no = 1; foreach ($kelompoks as $row): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= htmlspecialchars($row['kode_kelompok']) ?></td>
                                    <td><?= htmlspecialchars($row['tahun_ajaran']) ?></td>
                                    <td><?= htmlspecialchars($row['nama_guru']) ?></td>
                                    <td><?= htmlspecialchars($row['nama_perusahaan']) ?> (<?= htmlspecialchars($row['kota']) ?>)</td>
                                    <td>
                                        <a href="index.php?action=toggle_status&id=<?= $row['id'] ?>" class="text-decoration-none" onclick="return confirm('Ubah status kelompok ini?');">
                                            <?php if ($row['status'] === 'Aktif'): ?>
                                                <span class="badge bg-success">Aktif</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Selesai</span>
                                            <?php endif; ?>
                                        </a>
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
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="border-radius: 3px;">
            <div class="modal-header" style="background:#343a40; color:white;">
                <h5 class="modal-title">Tambah Kelompok</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="post">
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Kode Kelompok</label>
                        <input type="text" name="kode_kelompok" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Periode</label>
                        <select name="periode_id" class="form-select" required>
                            <option value="">-- Pilih Periode --</option>
                            <?php foreach ($periodes as $p): ?>
                                <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['tahun_ajaran']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Guru Pembimbing</label>
                        <select name="guru_id" class="form-select" required>
                            <option value="">-- Pilih Guru --</option>
                            <?php foreach ($gurus as $g): ?>
                                <option value="<?= $g['id'] ?>"><?= htmlspecialchars($g['nama_guru']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Tempat PKL</label>
                        <select name="tempat_id" class="form-select" required>
                            <option value="">-- Pilih Tempat PKL --</option>
                            <?php foreach ($tempats as $t): ?>
                                <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['nama_perusahaan']) ?> (<?= htmlspecialchars($t['kota']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Status</label>
                        <select name="status" class="form-select" required>
                            <option value="Aktif">Aktif</option>
                            <option value="Selesai">Selesai</option>
                        </select>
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
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="border-radius: 3px;">
            <div class="modal-header" style="background:#343a40; color:white;">
                <h5 class="modal-title">Edit Kelompok</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="post">
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="mb-3">
                        <label>Kode Kelompok</label>
                        <input type="text" name="kode_kelompok" id="edit_kode_kelompok" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Periode</label>
                        <select name="periode_id" id="edit_periode_id" class="form-select" required>
                            <?php foreach ($periodes as $p): ?>
                                <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['tahun_ajaran']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Guru Pembimbing</label>
                        <select name="guru_id" id="edit_guru_id" class="form-select" required>
                            <?php foreach ($gurus as $g): ?>
                                <option value="<?= $g['id'] ?>"><?= htmlspecialchars($g['nama_guru']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Tempat PKL</label>
                        <select name="tempat_id" id="edit_tempat_id" class="form-select" required>
                            <?php foreach ($tempats as $t): ?>
                                <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['nama_perusahaan']) ?> (<?= htmlspecialchars($t['kota']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Status</label>
                        <select name="status" id="edit_status" class="form-select" required>
                            <option value="Aktif">Aktif</option>
                            <option value="Selesai">Selesai</option>
                        </select>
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
    document.getElementById('edit_kode_kelompok').value = data.kode_kelompok;
    document.getElementById('edit_periode_id').value = data.periode_id;
    document.getElementById('edit_guru_id').value = data.guru_id;
    document.getElementById('edit_tempat_id').value = data.tempat_id;
    document.getElementById('edit_status').value = data.status;
    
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






