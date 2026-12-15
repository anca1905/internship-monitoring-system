<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';
checkRole('guru');
$guru_id = $_SESSION['guru_id'];

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}
$id = $_GET['id'];

// Verify
$stmtVerify = $pdo->prepare("
    SELECT p.*, s.nama_lengkap, s.nis, kls.nama_kelas, j.nama_jurusan
    FROM penilaian p
    JOIN siswa s ON p.siswa_id = s.id
    JOIN kelas kls ON s.kelas_id = kls.id
    JOIN jurusan j ON s.jurusan_id = j.id
    JOIN penempatan_pkl pp ON s.id = pp.siswa_id
    JOIN kelompok_pkl kp ON pp.kelompok_id = kp.id
    WHERE p.id = ? AND kp.guru_id = ?
");
$stmtVerify->execute([$id, $guru_id]);
$penilaian = $stmtVerify->fetch();

if (!$penilaian) {
    header("Location: index.php?error=Data tidak ditemukan atau tidak memiliki akses");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'update') {
    $kedisiplinan = $_POST['kedisiplinan'];
    $tanggung_jawab = $_POST['tanggung_jawab'];
    $kerja_sama = $_POST['kerja_sama'];
    $keterampilan = $_POST['keterampilan'];
    $sikap = $_POST['sikap'];
    $kehadiran = $_POST['kehadiran'];
    $catatan = $_POST['catatan'];

    $nilai_akhir = ($kedisiplinan + $tanggung_jawab + $kerja_sama + $keterampilan + $sikap + $kehadiran) / 6;
    
    $predikat = 'D';
    if ($nilai_akhir >= 85) $predikat = 'A';
    elseif ($nilai_akhir >= 70) $predikat = 'B';
    elseif ($nilai_akhir >= 55) $predikat = 'C';

    $stmtUpdate = $pdo->prepare("UPDATE penilaian SET 
        kedisiplinan = ?, tanggung_jawab = ?, kerja_sama = ?, 
        keterampilan = ?, sikap = ?, kehadiran = ?, 
        nilai_akhir = ?, predikat = ?, catatan = ? 
        WHERE id = ?");
    
    if ($stmtUpdate->execute([$kedisiplinan, $tanggung_jawab, $kerja_sama, $keterampilan, $sikap, $kehadiran, $nilai_akhir, $predikat, $catatan, $id])) {
        header("Location: index.php?success=Nilai berhasil diperbarui");
        exit;
    }
}

include '../../includes/header.php';
?>

<div class="card shadow-sm mb-5" style="max-width: 800px; margin: 0 auto;">
    <div class="card-header border-0 pt-5">
        <h3 class="card-title fw-bolder fs-3 text-dark">Edit Penilaian: <?= htmlspecialchars($penilaian['nama_lengkap']) ?></h3>
    </div>
    <div class="card-body">
        
        <div class="alert alert-light-primary d-flex align-items-center mb-5 rounded-3">
            <i class="fas fa-user-graduate fs-2x text-primary me-4"></i>
            <div>
                <strong>NIS:</strong> <?= htmlspecialchars($penilaian['nis']) ?> &nbsp;|&nbsp;
                <strong>Jurusan:</strong> <?= htmlspecialchars($penilaian['nama_jurusan']) ?> &nbsp;|&nbsp;
                <strong>Kelas:</strong> <?= htmlspecialchars($penilaian['nama_kelas']) ?>
            </div>
        </div>

            <form method="post">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Kedisiplinan (0-100)</label>
                        <input type="number" name="kedisiplinan" class="form-control calc-nilai" min="0" max="100" value="<?= htmlspecialchars($penilaian['kedisiplinan']) ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Tanggung Jawab (0-100)</label>
                        <input type="number" name="tanggung_jawab" class="form-control calc-nilai" min="0" max="100" value="<?= htmlspecialchars($penilaian['tanggung_jawab']) ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Kerja Sama (0-100)</label>
                        <input type="number" name="kerja_sama" class="form-control calc-nilai" min="0" max="100" value="<?= htmlspecialchars($penilaian['kerja_sama']) ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Keterampilan (0-100)</label>
                        <input type="number" name="keterampilan" class="form-control calc-nilai" min="0" max="100" value="<?= htmlspecialchars($penilaian['keterampilan']) ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Sikap (0-100)</label>
                        <input type="number" name="sikap" class="form-control calc-nilai" min="0" max="100" value="<?= htmlspecialchars($penilaian['sikap']) ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Kehadiran (0-100)</label>
                        <input type="number" name="kehadiran" class="form-control calc-nilai" min="0" max="100" value="<?= htmlspecialchars($penilaian['kehadiran']) ?>" required>
                    </div>
                </div>

                <hr>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label>Nilai Akhir</label>
                        <input type="text" id="nilai_akhir" class="form-control bg-light" value="<?= number_format($penilaian['nilai_akhir'], 2) ?>" readonly>
                    </div>
                    <div class="col-md-6">
                        <label>Predikat</label>
                        <input type="text" id="predikat" class="form-control bg-light" value="<?= htmlspecialchars($penilaian['predikat']) ?>" readonly>
                    </div>
                </div>

                <div class="mb-3">
                    <label>Catatan</label>
                    <textarea name="catatan" class="form-control" rows="3"><?= htmlspecialchars($penilaian['catatan']) ?></textarea>
                </div>

                <div class="text-end">
                    <a href="index.php" class="btn btn-secondary">Kembali</a>
                    <button type="submit" name="action" value="update" class="btn btn-primary">Simpan Penilaian</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.calc-nilai').forEach(item => {
    item.addEventListener('input', calculateNilai);
});

function calculateNilai() {
    let total = 0;
    let inputs = document.querySelectorAll('.calc-nilai');
    
    inputs.forEach(input => {
        total += parseFloat(input.value) || 0;
    });

    let avg = total / 6;
    document.getElementById('nilai_akhir').value = avg.toFixed(2);

    let predikat = 'D';
    if(avg >= 85) predikat = 'A';
    else if(avg >= 70) predikat = 'B';
    else if(avg >= 55) predikat = 'C';

    document.getElementById('predikat').value = predikat;
}
</script>

<?php include '../../includes/footer.php'; ?>
