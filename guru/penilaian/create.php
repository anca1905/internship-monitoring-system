<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';
checkRole('guru');

$guru_id = $_SESSION['guru_id'];
$siswa_id = $_GET['siswa_id'] ?? 0;
$msg = '';

$stmt = $pdo->prepare("SELECT s.nama_lengkap, s.nis, t.nama_perusahaan FROM siswa s JOIN penempatan_pkl p ON s.id = p.siswa_id JOIN kelompok_pkl k ON p.kelompok_id = k.id JOIN tempat_pkl t ON k.tempat_id = t.id WHERE s.id = ? AND k.guru_id = ?");
$stmt->execute([$siswa_id, $guru_id]);
$siswa = $stmt->fetch();

if (!$siswa) {
    die("Data tidak ditemukan atau Anda tidak memiliki akses.");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kedisiplinan = $_POST['kedisiplinan'];
    $tanggung_jawab = $_POST['tanggung_jawab'];
    $kerja_sama = $_POST['kerja_sama'];
    $keterampilan = $_POST['keterampilan'];
    $sikap = $_POST['sikap'];
    $kehadiran = $_POST['kehadiran'];
    $catatan = $_POST['catatan'];
    
    $nilai_akhir = ($kedisiplinan + $tanggung_jawab + $kerja_sama + $keterampilan + $sikap + $kehadiran) / 6;
    
    if($nilai_akhir >= 85) $predikat = 'A';
    elseif($nilai_akhir >= 70) $predikat = 'B';
    elseif($nilai_akhir >= 55) $predikat = 'C';
    else $predikat = 'D';

    $stmtInsert = $pdo->prepare("INSERT INTO penilaian (siswa_id, guru_id, kedisiplinan, tanggung_jawab, kerja_sama, keterampilan, sikap, kehadiran, nilai_akhir, predikat, catatan) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    if ($stmtInsert->execute([$siswa_id, $guru_id, $kedisiplinan, $tanggung_jawab, $kerja_sama, $keterampilan, $sikap, $kehadiran, $nilai_akhir, $predikat, $catatan])) {
        header("Location: index.php");
        exit;
    } else {
        $msg = '<div class="alert alert-danger">Gagal menyimpan penilaian.</div>';
    }
}

include '../../includes/header.php';
?>

<div class="card shadow-sm mb-5" style="max-width: 850px; margin: 0 auto;">
    <div class="card-header border-0 pt-5">
        <h3 class="card-title fw-bolder fs-3 text-dark">Form Penilaian PKL Siswa</h3>
    </div>
    <div class="card-body">
        <?= $msg ?>
        <div class="alert alert-light-primary d-flex align-items-center mb-5 rounded-3">
            <i class="fas fa-user-graduate fs-2x text-primary me-4"></i>
            <div>
                <strong class="fs-6"><?= htmlspecialchars($siswa['nama_lengkap']) ?></strong> (NIS: <?= htmlspecialchars($siswa['nis']) ?>)<br>
                <span class="text-muted fs-7">Tempat PKL: <?= htmlspecialchars($siswa['nama_perusahaan']) ?></span>
            </div>
        </div>
        
        <form method="post">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label>Kedisiplinan (0-100)</label>
                    <input type="number" name="kedisiplinan" class="form-control" min="0" max="100" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label>Tanggung Jawab (0-100)</label>
                    <input type="number" name="tanggung_jawab" class="form-control" min="0" max="100" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label>Kerja Sama (0-100)</label>
                    <input type="number" name="kerja_sama" class="form-control" min="0" max="100" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label>Keterampilan (0-100)</label>
                    <input type="number" name="keterampilan" class="form-control" min="0" max="100" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label>Sikap/Etika (0-100)</label>
                    <input type="number" name="sikap" class="form-control" min="0" max="100" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label>Kehadiran (0-100)</label>
                    <input type="number" name="kehadiran" class="form-control" min="0" max="100" required>
                </div>
            </div>
            <div class="mb-3">
                <label>Catatan Guru</label>
                <textarea name="catatan" class="form-control" rows="3"></textarea>
            </div>
            
            <button type="submit" class="btn btn-primary">Simpan Penilaian</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>


