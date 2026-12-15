<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';
checkRole('admin');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    try {
        if ($action == 'tambah') {
            $nip = htmlspecialchars($_POST['nip']);
            $nama_guru = htmlspecialchars($_POST['nama_guru']);
            $jk = $_POST['jk'];
            $no_hp = htmlspecialchars($_POST['no_hp']);
            $email = htmlspecialchars($_POST['email']);
            $username = $nip;
            $password = password_hash('123456', PASSWORD_DEFAULT);
            
            $pdo->beginTransaction();
            
            $stmtUser = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'guru')");
            $stmtUser->execute([$username, $password]);
            $user_id = $pdo->lastInsertId();
            
            $stmtGuru = $pdo->prepare("INSERT INTO guru (user_id, nip, nama_guru, jk, no_hp, email) VALUES (?, ?, ?, ?, ?, ?)");
            $stmtGuru->execute([$user_id, $nip, $nama_guru, $jk, $no_hp, $email]);
            
            $pdo->commit();
            header('Location: index.php?success=' . urlencode('Data guru berhasil ditambahkan'));
            exit;
        } elseif ($action == 'edit') {
            $id = $_POST['id'];
            $nip = htmlspecialchars($_POST['nip']);
            $nama_guru = htmlspecialchars($_POST['nama_guru']);
            $jk = $_POST['jk'];
            $no_hp = htmlspecialchars($_POST['no_hp']);
            $email = htmlspecialchars($_POST['email']);
            
            $stmt = $pdo->prepare("UPDATE guru SET nip = ?, nama_guru = ?, jk = ?, no_hp = ?, email = ? WHERE id = ?");
            $stmt->execute([$nip, $nama_guru, $jk, $no_hp, $email, $id]);
            header('Location: index.php?success=' . urlencode('Data guru berhasil diperbarui'));
            exit;
        } elseif ($action == 'reset_password') {
            $user_id = $_POST['user_id'];
            $password = password_hash('123456', PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->execute([$password, $user_id]);
            header('Location: index.php?success=' . urlencode('Password berhasil direset menjadi 123456'));
            exit;
        }
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        header('Location: index.php?error=' . urlencode('Gagal memproses data: ' . $e->getMessage()));
        exit;
    }
}

if (isset($_GET['action']) && $_GET['action'] == 'hapus' && isset($_GET['id']) && isset($_GET['user_id'])) {
    try {
        $pdo->beginTransaction();
        $stmtGuru = $pdo->prepare("DELETE FROM guru WHERE id = ?");
        $stmtGuru->execute([$_GET['id']]);
        
        $stmtUser = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmtUser->execute([$_GET['user_id']]);
        
        $pdo->commit();
        header('Location: index.php?success=' . urlencode('Data guru berhasil dihapus'));
        exit;
    } catch (PDOException $e) {
        $pdo->rollBack();
        header('Location: index.php?error=' . urlencode('Gagal menghapus data: ' . $e->getMessage()));
        exit;
    }
}

$stmt = $pdo->query("SELECT g.*, u.username FROM guru g JOIN users u ON g.user_id = u.id ORDER BY g.nama_guru ASC");
$guruList = $stmt->fetchAll();

include '../../includes/header.php';
?>

<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="text-dark"><i class="fas fa-chalkboard-teacher"></i> Data Guru</h4>
        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="fas fa-plus"></i> Tambah Guru
        </button>
    </div>

    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle table-row-dashed fs-6 gy-5 init-datatable">
                    <thead class="table-light">
                        <tr class="text-start text-gray-800 fw-bolder fs-7 text-uppercase gs-0">
                            <th width="5%" class="text-center">No</th>
                            <th>NIP</th>
                            <th>Nama Guru</th>
                            <th>L/P</th>
                            <th>No HP</th>
                            <th>Email</th>
                            <th width="20%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($guruList) > 0): ?>
                            <?php foreach ($guruList as $index => $g): ?>
                                <tr>
                                    <td class="text-center"><?= $index + 1 ?></td>
                                    <td><?= htmlspecialchars($g['nip']) ?></td>
                                    <td><?= htmlspecialchars($g['nama_guru']) ?></td>
                                    <td><?= $g['jk'] == 'L' ? 'Laki-laki' : 'Perempuan' ?></td>
                                    <td><?= htmlspecialchars($g['no_hp']) ?></td>
                                    <td><?= htmlspecialchars($g['email']) ?></td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-info text-white" onclick="resetPassword('<?= $g['user_id'] ?>')" title="Reset Password">
                                            <i class="fas fa-key"></i>
                                        </button>
                                        <button class="btn btn-sm btn-warning text-white" onclick="editData('<?= $g['id'] ?>', '<?= htmlspecialchars($g['nip'], ENT_QUOTES) ?>', '<?= htmlspecialchars($g['nama_guru'], ENT_QUOTES) ?>', '<?= $g['jk'] ?>', '<?= htmlspecialchars($g['no_hp'], ENT_QUOTES) ?>', '<?= htmlspecialchars($g['email'], ENT_QUOTES) ?>')" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger" onclick="confirmDelete('index.php?action=hapus&id=<?= $g['id'] ?>&user_id=<?= $g['user_id'] ?>')" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center">Tidak ada data guru.</td>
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
                <h5 class="modal-title">Tambah Guru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="post">
                <input type="hidden" name="action" value="tambah">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">NIP</label>
                        <input type="text" name="nip" class="form-control form-control-sm" required>
                        <small class="text-muted">Juga digunakan sebagai username.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama_guru" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jenis Kelamin</label>
                        <select name="jk" class="form-select form-select-sm" required>
                            <option value="">-- Pilih --</option>
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">No HP</label>
                        <input type="text" name="no_hp" class="form-control form-control-sm">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control form-control-sm">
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
                <h5 class="modal-title">Edit Guru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="post">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="edit_id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">NIP</label>
                        <input type="text" name="nip" id="edit_nip" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama_guru" id="edit_nama_guru" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jenis Kelamin</label>
                        <select name="jk" id="edit_jk" class="form-select form-select-sm" required>
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">No HP</label>
                        <input type="text" name="no_hp" id="edit_no_hp" class="form-control form-control-sm">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" id="edit_email" class="form-control form-control-sm">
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

<!-- Modal Reset Password -->
<div class="modal fade" id="modalReset" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="border-radius: 3px;">
            <div class="modal-header" style="background:#17a2b8; color:white;">
                <h5 class="modal-title">Reset Password</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="post">
                <input type="hidden" name="action" value="reset_password">
                <input type="hidden" name="user_id" id="reset_user_id">
                <div class="modal-body">
                    <p>Anda yakin ingin mereset password pengguna ini? Password akan direset menjadi <strong>123456</strong>.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info btn-sm text-white">Ya, Reset Password</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editData(id, nip, nama_guru, jk, no_hp, email) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_nip').value = nip;
    document.getElementById('edit_nama_guru').value = nama_guru;
    document.getElementById('edit_jk').value = jk;
    document.getElementById('edit_no_hp').value = no_hp;
    document.getElementById('edit_email').value = email;
    new bootstrap.Modal(document.getElementById('modalEdit')).show();
}

function resetPassword(userId) {
    document.getElementById('reset_user_id').value = userId;
    new bootstrap.Modal(document.getElementById('modalReset')).show();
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




