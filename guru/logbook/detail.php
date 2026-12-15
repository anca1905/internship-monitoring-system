<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';
checkRole('guru');

$guru_id = $_SESSION['guru_id'];

// Update validasi
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id      = (int)$_POST['id'];
    $status  = $_POST['status'] ?? '';
    $catatan = trim($_POST['catatan'] ?? '');

    if (!in_array($status, ['disetujui', 'ditolak'])) {
        header('Location: index.php?error=' . urlencode('Status tidak valid.'));
        exit;
    }
    if ($status === 'ditolak' && $catatan === '') {
        header('Location: detail.php?id=' . $id . '&error=' . urlencode('Catatan wajib diisi jika ditolak.'));
        exit;
    }

    $upd = $pdo->prepare("UPDATE logbook SET status=?, catatan_guru=? WHERE id=?");
    $upd->execute([$status, $catatan, $id]);

    $msg = $status === 'disetujui' ? 'Logbook berhasil disetujui.' : 'Logbook berhasil ditolak.';
    header('Location: index.php?success=' . urlencode($msg));
    exit;
}

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("
    SELECT l.*, s.nama_lengkap AS nama_siswa, s.nis, t.nama_perusahaan
    FROM logbook l
    JOIN siswa s ON l.siswa_id = s.id
    JOIN penempatan_pkl p ON l.siswa_id = p.siswa_id
    JOIN kelompok_pkl k ON p.kelompok_id = k.id
    JOIN tempat_pkl t ON k.tempat_id = t.id
    WHERE l.id = ? AND k.guru_id = ?
");
$stmt->execute([$id, $guru_id]);
$lb = $stmt->fetch();

if (!$lb) {
    header('Location: index.php');
    exit;
}

include '../../includes/header.php';
?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= $base_url ?>/guru/dashboard.php">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="index.php">Validasi Logbook</a></li>
        <li class="breadcrumb-item active">Detail & Validasi</li>
    </ol>
</nav>

<?php if (isset($_GET['error'])): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
<?php endif; ?>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-book me-2"></i>Detail Logbook Siswa</h3></div>
            <div class="card-body">
                <?php if ($lb['status'] === 'ditolak' && $lb['catatan_guru']): ?>
                    <div class="alert alert-danger"><strong>Alasan Penolakan:</strong> <?= nl2br(htmlspecialchars($lb['catatan_guru'])) ?></div>
                <?php endif; ?>
                <table class="table table-bordered table-sm">
                    <tr><th width="180">Nama Siswa</th><td><?= htmlspecialchars($lb['nama_siswa']) ?> (NIS: <?= htmlspecialchars($lb['nis']) ?>)</td></tr>
                    <tr><th>Tempat PKL</th><td><?= htmlspecialchars($lb['nama_perusahaan']) ?></td></tr>
                    <tr><th>Tanggal</th><td><?= date('d F Y', strtotime($lb['tanggal'])) ?></td></tr>
                    <tr><th>Waktu Kegiatan</th><td><?= date('H:i', strtotime($lb['jam_mulai'])) ?> – <?= date('H:i', strtotime($lb['jam_selesai'])) ?></td></tr>
                    <tr><th>Kegiatan</th><td><?= nl2br(htmlspecialchars($lb['kegiatan'])) ?></td></tr>
                    <tr><th>Hasil Kegiatan</th><td><?= nl2br(htmlspecialchars($lb['hasil'])) ?></td></tr>
                    <tr><th>Kendala</th><td><?= $lb['kendala'] ? nl2br(htmlspecialchars($lb['kendala'])) : '<em class="text-muted">-</em>' ?></td></tr>
                    <tr><th>Solusi</th><td><?= $lb['solusi'] ? nl2br(htmlspecialchars($lb['solusi'])) : '<em class="text-muted">-</em>' ?></td></tr>
                    <tr>
                        <th>Status Saat Ini</th>
                        <td>
                            <?php if ($lb['status'] === 'menunggu'): ?>
                                <span class="badge bg-warning text-dark">Menunggu Validasi</span>
                            <?php elseif ($lb['status'] === 'disetujui'): ?>
                                <span class="badge bg-success">Disetujui</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Ditolak</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php if (!empty($lb['dokumentasi'])): ?>
                    <tr>
                        <th>Dokumentasi</th>
                        <td>
                            <img src="<?= $base_url ?>/uploads/logbook/<?= htmlspecialchars($lb['dokumentasi']) ?>" class="img-fluid" style="max-height:300px; border-radius:3px;">
                        </td>
                    </tr>
                    <?php endif; ?>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-check-square me-2"></i>Form Validasi</h3></div>
            <div class="card-body">
                <form method="post" action="detail.php">
                    <input type="hidden" name="id" value="<?= $lb['id'] ?>">
                    <div class="mb-3">
                        <label class="form-label">Status Validasi</label>
                        <select name="status" class="form-select" required>
                            <option value="">-- Pilih Status --</option>
                            <option value="disetujui" <?= $lb['status']==='disetujui'?'selected':'' ?>>✓ Setujui Logbook</option>
                            <option value="ditolak"   <?= $lb['status']==='ditolak'  ?'selected':'' ?>>✗ Tolak Logbook</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Catatan <small class="text-danger">(wajib jika ditolak)</small></label>
                        <textarea name="catatan" class="form-control" rows="4" placeholder="Berikan catatan/masukan untuk siswa..."><?= htmlspecialchars($lb['catatan_guru'] ?? '') ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-save me-1"></i>Simpan Validasi</button>
                </form>
                <div class="mt-2">
                    <a href="index.php" class="btn btn-secondary w-100"><i class="fas fa-arrow-left me-1"></i>Kembali</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>


