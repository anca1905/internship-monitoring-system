<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';
checkRole('guru');

$guru_id = $_SESSION['guru_id'];
$id = (int)($_GET['id'] ?? 0);

// Verifikasi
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
    echo '<div class="alert alert-danger m-3">Data tidak ditemukan atau tidak memiliki akses.</div>';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status  = $_POST['status'] ?? '';
    $catatan = trim($_POST['catatan'] ?? '');

    if (!in_array($status, ['disetujui', 'ditolak'])) {
        echo '<script>Swal.fire({icon:"error",title:"Gagal",text:"Status tidak valid."});</script>';
        exit;
    }
    if ($status === 'ditolak' && $catatan === '') {
        echo '<script>Swal.fire({icon:"warning",title:"Perhatian",text:"Catatan wajib diisi jika logbook ditolak."});</script>';
        exit;
    }

    $upd = $pdo->prepare("UPDATE logbook SET status=?, catatan_guru=? WHERE id=?");
    $upd->execute([$status, $catatan, $id]);

    $lbl = $status === 'disetujui' ? 'Logbook berhasil disetujui.' : 'Logbook berhasil ditolak.';
    echo "<script>
    Swal.fire({icon:'success',title:'Berhasil',text:'" . $lbl . "',showConfirmButton:false,timer:1500})
    .then(()=>{ window.parent.postMessage('refresh','*'); document.querySelector('[data-bs-dismiss=modal]')?.click(); });
    </script>";
    exit;
}

// Status badge
$badgeMap = ['menunggu' => 'bg-warning text-dark', 'disetujui' => 'bg-success', 'ditolak' => 'bg-danger'];
$badgeCls = $badgeMap[$lb['status']] ?? 'bg-secondary';
?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if ($lb['status'] === 'ditolak' && $lb['catatan_guru']): ?>
    <div class="alert alert-danger mb-3"><strong>Alasan Penolakan:</strong> <?= nl2br(htmlspecialchars($lb['catatan_guru'])) ?></div>
<?php elseif ($lb['status'] === 'disetujui' && $lb['catatan_guru']): ?>
    <div class="alert alert-success mb-3"><strong>Catatan Guru:</strong> <?= nl2br(htmlspecialchars($lb['catatan_guru'])) ?></div>
<?php endif; ?>

<table class="table table-bordered table-sm mb-3">
    <tr><th width="170">Nama Siswa</th><td><?= htmlspecialchars($lb['nama_siswa']) ?> (<?= htmlspecialchars($lb['nis']) ?>)</td></tr>
    <tr><th>Tempat PKL</th><td><?= htmlspecialchars($lb['nama_perusahaan']) ?></td></tr>
    <tr><th>Tanggal</th><td><?= date('d/m/Y', strtotime($lb['tanggal'])) ?></td></tr>
    <tr><th>Waktu</th><td><?= date('H:i', strtotime($lb['jam_mulai'])) ?> – <?= date('H:i', strtotime($lb['jam_selesai'])) ?></td></tr>
    <tr><th>Kegiatan</th><td><?= nl2br(htmlspecialchars($lb['kegiatan'])) ?></td></tr>
    <tr><th>Hasil</th><td><?= nl2br(htmlspecialchars($lb['hasil'])) ?></td></tr>
    <tr><th>Kendala</th><td><?= nl2br(htmlspecialchars($lb['kendala'] ?? '-')) ?></td></tr>
    <tr><th>Solusi</th><td><?= nl2br(htmlspecialchars($lb['solusi'] ?? '-')) ?></td></tr>
    <tr><th>Status</th><td><span class="badge <?= $badgeCls ?>"><?= ucfirst($lb['status']) ?></span></td></tr>
    <?php if (!empty($lb['dokumentasi'])): ?>
    <tr><th>Foto</th><td><img src="<?= $base_url ?>/uploads/logbook/<?= htmlspecialchars($lb['dokumentasi']) ?>" class="img-fluid rounded" style="max-height:200px;"></td></tr>
    <?php endif; ?>
</table>

<form method="post">
    <div class="row g-2">
        <div class="col-md-4">
            <label class="form-label fw-bold">Validasi Status</label>
            <select name="status" class="form-select form-select-sm" required>
                <option value="">-- Pilih --</option>
                <option value="disetujui" <?= $lb['status']==='disetujui'?'selected':'' ?>>✓ Setujui</option>
                <option value="ditolak"   <?= $lb['status']==='ditolak'  ?'selected':'' ?>>✗ Tolak</option>
            </select>
        </div>
        <div class="col-md-8">
            <label class="form-label fw-bold">Catatan (wajib jika ditolak)</label>
            <textarea name="catatan" class="form-control form-control-sm" rows="2" placeholder="Isi catatan untuk siswa..."><?= htmlspecialchars($lb['catatan_guru'] ?? '') ?></textarea>
        </div>
    </div>
    <div class="mt-3">
        <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-save me-1"></i>Simpan Validasi</button>
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
    </div>
</form>


