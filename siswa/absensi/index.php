<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';
checkRole('siswa');
$siswa_id = $_SESSION['siswa_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'tambah') {
        $tanggal = htmlspecialchars($_POST['tanggal'] ?? '');
        $jam_masuk = htmlspecialchars($_POST['jam_masuk'] ?? '');
        $status = htmlspecialchars($_POST['status'] ?? '');
        $keterangan = htmlspecialchars($_POST['keterangan'] ?? '');
        
        // Check if attendance already exists for this date
        $stmt_check = $pdo->prepare("SELECT id FROM absensi WHERE siswa_id = ? AND tanggal = ?");
        $stmt_check->execute([$siswa_id, $tanggal]);
        if ($stmt_check->fetch()) {
            header("Location: index.php?error=exists");
            exit;
        }

        $dokumentasi = '';
        if (isset($_FILES['dokumentasi']) && $_FILES['dokumentasi']['error'] === UPLOAD_ERR_OK) {
            $tmp_name = $_FILES['dokumentasi']['tmp_name'];
            $name = basename($_FILES['dokumentasi']['name']);
            $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png'];
            $size = $_FILES['dokumentasi']['size'];
            
            if (in_array($ext, $allowed) && $size <= 2097152) {
                $upload_dir = '../../uploads/dokumentasi/';
                if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
                $dokumentasi = uniqid() . '_absen_' . $siswa_id . '.' . $ext;
                move_uploaded_file($tmp_name, $upload_dir . $dokumentasi);
            } else {
                header("Location: index.php?error=upload");
                exit;
            }
        }

        $stmt = $pdo->prepare("INSERT INTO absensi (siswa_id, tanggal, jam_masuk, status, keterangan, dokumentasi) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$siswa_id, $tanggal, $jam_masuk, $status, $keterangan, $dokumentasi])) {
            header("Location: index.php?success=1");
            exit;
        } else {
            header("Location: index.php?error=1");
            exit;
        }
    }
}

include '../../includes/header.php';

// Summary query
$stmt_sum = $pdo->prepare("SELECT 
    SUM(CASE WHEN status = 'hadir' THEN 1 ELSE 0 END) as total_hadir,
    SUM(CASE WHEN status = 'izin' THEN 1 ELSE 0 END) as total_izin,
    SUM(CASE WHEN status = 'sakit' THEN 1 ELSE 0 END) as total_sakit,
    SUM(CASE WHEN status = 'alpa' THEN 1 ELSE 0 END) as total_alpa
    FROM absensi WHERE siswa_id = ?");
$stmt_sum->execute([$siswa_id]);
$summary = $stmt_sum->fetch();

// List query
$stmt = $pdo->prepare("SELECT * FROM absensi WHERE siswa_id = ? ORDER BY tanggal DESC, jam_masuk DESC");
$stmt->execute([$siswa_id]);
$absensi = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-5">
    <h3 class="card-title text-dark fw-bolder mb-0">Data Absensi Siswa</h3>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="fas fa-plus me-2"></i> Tambah Absensi
    </button>
</div>

<!-- Summary Cards -->
<div class="row g-5 g-xl-8 mb-5">
    <div class="col-xl-3 col-6">
        <div class="card bg-light-success card-xl-stretch mb-xl-8">
            <div class="card-body">
                <i class="fas fa-check-circle text-success fs-2x mb-3"></i>
                <div class="text-gray-900 fw-bolder fs-2 mb-1"><?= (int)($summary['total_hadir'] ?? 0) ?></div>
                <div class="fw-bold text-gray-500">Hadir</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-6">
        <div class="card bg-light-primary card-xl-stretch mb-xl-8">
            <div class="card-body">
                <i class="fas fa-info-circle text-primary fs-2x mb-3"></i>
                <div class="text-gray-900 fw-bolder fs-2 mb-1"><?= (int)($summary['total_izin'] ?? 0) ?></div>
                <div class="fw-bold text-gray-500">Izin</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-6">
        <div class="card bg-light-warning card-xl-stretch mb-xl-8">
            <div class="card-body">
                <i class="fas fa-notes-medical text-warning fs-2x mb-3"></i>
                <div class="text-gray-900 fw-bolder fs-2 mb-1"><?= (int)($summary['total_sakit'] ?? 0) ?></div>
                <div class="fw-bold text-gray-500">Sakit</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-6">
        <div class="card bg-light-danger card-xl-stretch mb-xl-8">
            <div class="card-body">
                <i class="fas fa-times-circle text-danger fs-2x mb-3"></i>
                <div class="text-gray-900 fw-bolder fs-2 mb-1"><?= (int)($summary['total_alpa'] ?? 0) ?></div>
                <div class="fw-bold text-gray-500">Alpa</div>
            </div>
        </div>
    </div>
</div>

<div class="card mb-5 mb-xl-8">
    <div class="card-header border-0 pt-5">
        <h3 class="card-title align-items-start flex-column">
            <span class="card-label fw-bolder fs-3 mb-1">Riwayat Absensi</span>
            <span class="text-muted mt-1 fw-bold fs-7">Catatan absensi harian PKL</span>
        </h3>
    </div>
    <div class="card-body py-3">
        <div class="table-responsive">
            <table class="table align-middle table-row-dashed fs-6 gy-5 init-datatable">
                <thead>
                    <tr class="text-start text-gray-800 fw-bolder fs-7 text-uppercase gs-0">
                        <th width="5%">No</th>
                        <th>Tanggal</th>
                        <th>Jam Masuk</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                        <th width="10%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($absensi) > 0): ?>
                        <?php foreach ($absensi as $index => $row): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                                <td><?= substr($row['jam_masuk'], 0, 5) ?></td>
                                <td>
                                    <?php 
                                    $badge = 'badge-light-secondary';
                                    if($row['status'] == 'hadir') $badge = 'badge-light-success';
                                    elseif($row['status'] == 'izin') $badge = 'badge-light-primary';
                                    elseif($row['status'] == 'sakit') $badge = 'badge-light-warning';
                                    elseif($row['status'] == 'alpa') $badge = 'badge-light-danger';
                                    ?>
                                    <span class="badge <?= $badge ?> text-uppercase"><?= htmlspecialchars($row['status']) ?></span>
                                </td>
                                <td><?= htmlspecialchars($row['keterangan'] ?? '-') ?></td>
                                <td>
                                    <button class="btn btn-icon btn-light-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalView<?= $row['id'] ?>">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- View Modals (Rendered Outside Table) -->
<?php foreach ($absensi as $row): ?>
    <?php 
    $badge = 'badge-light-secondary';
    if($row['status'] == 'hadir') $badge = 'badge-light-success';
    elseif($row['status'] == 'izin') $badge = 'badge-light-primary';
    elseif($row['status'] == 'sakit') $badge = 'badge-light-warning';
    elseif($row['status'] == 'alpa') $badge = 'badge-light-danger';
    ?>
    <div class="modal fade" id="modalView<?= $row['id'] ?>" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bolder">Detail Absensi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <table class="table table-sm table-borderless">
                        <tr><th width="35%" class="fw-bold text-gray-600">Tanggal</th><td>: <?= date('d/m/Y', strtotime($row['tanggal'])) ?></td></tr>
                        <tr><th class="fw-bold text-gray-600">Jam Masuk</th><td>: <?= substr($row['jam_masuk'], 0, 5) ?></td></tr>
                        <tr><th class="fw-bold text-gray-600">Status</th><td>: <span class="badge <?= $badge ?> text-uppercase"><?= htmlspecialchars($row['status']) ?></span></td></tr>
                        <tr><th class="fw-bold text-gray-600">Keterangan</th><td>: <?= nl2br(htmlspecialchars($row['keterangan'] ?? '-')) ?></td></tr>
                        <?php if(!empty($row['dokumentasi'])): ?>
                        <tr><th class="fw-bold text-gray-600 align-top">Dokumentasi</th><td>: 
                            <div class="mt-2">
                                <img src="../../uploads/dokumentasi/<?= htmlspecialchars($row['dokumentasi']) ?>" class="img-fluid rounded border shadow-sm" style="max-height: 250px;">
                            </div>
                        </td></tr>
                        <?php endif; ?>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
<?php endforeach; ?>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bolder">Tambah Absensi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="post" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="mb-4">
                        <label class="form-label fw-bold">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold">Jam Masuk</label>
                        <input type="time" name="jam_masuk" class="form-control" value="<?= date('H:i') ?>" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="">-- Pilih Status --</option>
                            <option value="hadir">Hadir</option>
                            <option value="izin">Izin</option>
                            <option value="sakit">Sakit</option>
                            <option value="alpa">Alpa</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold">Keterangan (Opsional)</label>
                        <textarea name="keterangan" class="form-control" rows="3" placeholder="Tulis keterangan jika izin/sakit..."></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold">Bukti Foto / Surat (Opsional, JPG/PNG Max 2MB)</label>
                        <input type="file" name="dokumentasi" class="form-control" accept=".jpg,.jpeg,.png">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="action" value="tambah" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php if(isset($_GET['success'])): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        text: 'Data absensi berhasil disimpan.',
        showConfirmButton: false,
        timer: 1500
    }).then(() => { window.location.href = 'index.php'; });
});
</script>
<?php endif; ?>

<?php if(isset($_GET['error'])): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    let msg = 'Gagal menyimpan data.';
    <?php if($_GET['error'] == 'upload') echo "msg = 'Gagal upload file. Format tidak sesuai atau ukuran terlalu besar (Max 2MB).';"; ?>
    <?php if($_GET['error'] == 'exists') echo "msg = 'Absensi untuk tanggal ini sudah ada.';"; ?>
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

