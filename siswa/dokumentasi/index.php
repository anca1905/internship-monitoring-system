<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';
checkRole('siswa');
$siswa_id = $_SESSION['siswa_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'tambah') {
        $tanggal = htmlspecialchars($_POST['tanggal'] ?? '');
        $judul = htmlspecialchars($_POST['judul'] ?? '');
        $deskripsi = htmlspecialchars($_POST['deskripsi'] ?? '');
        
        $foto = '';
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $tmp_name = $_FILES['foto']['tmp_name'];
            $name = basename($_FILES['foto']['name']);
            $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png'];
            $size = $_FILES['foto']['size'];
            
            if (in_array($ext, $allowed) && $size <= 2097152) {
                $upload_dir = '../../uploads/dokumentasi/';
                if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
                $foto = uniqid() . '_dok_' . $siswa_id . '.' . $ext;
                move_uploaded_file($tmp_name, $upload_dir . $foto);
            } else {
                header("Location: index.php?error=upload");
                exit;
            }
        } else {
            header("Location: index.php?error=nofile");
            exit;
        }

        $stmt = $pdo->prepare("INSERT INTO dokumentasi (siswa_id, tanggal, judul, deskripsi, foto, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
        if ($stmt->execute([$siswa_id, $tanggal, $judul, $deskripsi, $foto])) {
            header("Location: index.php?success=1");
            exit;
        } else {
            header("Location: index.php?error=1");
            exit;
        }
    }
}

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    // check ownership and get foto
    $stmt = $pdo->prepare("SELECT foto FROM dokumentasi WHERE id = ? AND siswa_id = ?");
    $stmt->execute([$id, $siswa_id]);
    $row = $stmt->fetch();
    if ($row) {
        $file_path = '../../uploads/dokumentasi/' . $row['foto'];
        if (file_exists($file_path)) unlink($file_path);
        
        $stmt_del = $pdo->prepare("DELETE FROM dokumentasi WHERE id = ? AND siswa_id = ?");
        if ($stmt_del->execute([$id, $siswa_id])) {
            header("Location: index.php?success=deleted");
            exit;
        }
    }
    header("Location: index.php?error=1");
    exit;
}

include '../../includes/header.php';

$stmt = $pdo->prepare("SELECT * FROM dokumentasi WHERE siswa_id = ? ORDER BY tanggal DESC, created_at DESC");
$stmt->execute([$siswa_id]);
$docs = $stmt->fetchAll();
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-5">
    <h3 class="card-title text-dark fw-bolder mb-0">Dokumentasi Kegiatan PKL</h3>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="fas fa-plus me-1"></i> Tambah Dokumentasi
    </button>
</div>

<div class="row g-4">
    <?php if (count($docs) > 0): ?>
        <?php foreach ($docs as $doc): ?>
        <div class="col-12 col-sm-6 col-lg-4 mb-3">
            <div class="card h-100 shadow-sm rounded-3 border-0 overflow-hidden">
                <img src="../../uploads/dokumentasi/<?= htmlspecialchars($doc['foto']) ?>" 
                     class="card-img-top" style="height: 200px; object-fit: cover; cursor: pointer;"
                     data-bs-toggle="modal" data-bs-target="#modalView<?= $doc['id'] ?>" alt="Dokumentasi">
                <div class="card-body p-4">
                    <h5 class="card-title text-dark fw-bolder fs-6 mb-2"><?= htmlspecialchars($doc['judul']) ?></h5>
                    <p class="card-text fs-8 text-muted mb-2"><i class="fas fa-calendar-alt text-primary me-1"></i> <?= date('d/m/Y', strtotime($doc['tanggal'])) ?></p>
                    <p class="card-text fs-7 text-gray-600 mb-0"><?= htmlspecialchars(substr($doc['deskripsi'], 0, 90)) ?><?= strlen($doc['deskripsi']) > 90 ? '...' : '' ?></p>
                </div>
                <div class="card-footer bg-white border-top-0 d-flex justify-content-end p-4 pt-0">
                    <button type="button" class="btn btn-light-danger btn-sm" onclick="confirmDelete('?hapus=<?= $doc['id'] ?>')">
                        <i class="fas fa-trash me-1"></i> Hapus
                    </button>
                </div>
            </div>
        </div>

            <!-- View Modal -->
            <div class="modal fade" id="modalView<?= $doc['id'] ?>" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
                    <div class="modal-content rounded-1">
                        <div class="modal-header bg-dark text-white rounded-top-1">
                            <h5 class="modal-title"><?= htmlspecialchars($doc['judul']) ?></h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body text-center">
                            <img src="../../uploads/dokumentasi/<?= htmlspecialchars($doc['foto']) ?>" class="img-fluid rounded mb-3" style="max-height: 500px;">
                            <p class="text-start"><strong>Tanggal:</strong> <?= date('d/m/Y', strtotime($doc['tanggal'])) ?></p>
                            <p class="text-start mb-0"><strong>Deskripsi:</strong><br><?= nl2br(htmlspecialchars($doc['deskripsi'])) ?></p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary btn-sm rounded-1" data-bs-dismiss="modal">Tutup</button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center text-muted my-5">
                Belum ada data dokumentasi.
            </div>
        <?php endif; ?>
    </div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-1">
            <div class="modal-header bg-dark text-white rounded-top-1">
                <h5 class="modal-title">Tambah Dokumentasi</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="post" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Judul Dokumentasi</label>
                        <input type="text" name="judul" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Upload Foto (Wajib, JPG/PNG Max 2MB)</label>
                        <input type="file" name="foto" class="form-control" accept=".jpg,.jpeg,.png" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm rounded-1" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="action" value="tambah" class="btn btn-primary btn-sm rounded-1">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function confirmDelete(url) {
    Swal.fire({
        title: 'Hapus Dokumentasi?',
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

<?php if(isset($_GET['success'])): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        text: '<?= $_GET['success'] == 'deleted' ? 'Dokumentasi berhasil dihapus.' : 'Data dokumentasi berhasil disimpan.' ?>',
        showConfirmButton: false,
        timer: 1500
    }).then(() => { window.location.href = 'index.php'; });
});
</script>
<?php endif; ?>

<?php if(isset($_GET['error'])): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    let msg = 'Terjadi kesalahan.';
    <?php if($_GET['error'] == 'upload') echo "msg = 'Gagal upload file. Format tidak sesuai atau ukuran terlalu besar (Max 2MB).';"; ?>
    <?php if($_GET['error'] == 'nofile') echo "msg = 'File foto wajib diupload.';"; ?>
    Swal.fire({
        icon: 'error',
        title: 'Error',
        text: msg,
        showConfirmButton: true
    }).then(() => { window.location.href = 'index.php'; });
});
</script>
<?php endif; ?>

<?php include '../../includes/footer.php'; ?>


