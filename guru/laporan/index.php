<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';
checkRole('guru');
$guru_id = $_SESSION['guru_id'];

// Get periode for filter
$stmtPeriode = $pdo->prepare("SELECT DISTINCT p.id, p.tahun_ajaran FROM kelompok_pkl k JOIN periode_pkl p ON k.periode_id = p.id WHERE k.guru_id = ? ORDER BY p.tahun_ajaran DESC");
$stmtPeriode->execute([$guru_id]);
$periodes = $stmtPeriode->fetchAll();

$filter_periode = $_GET['periode'] ?? '';
$filter_status = $_GET['status'] ?? '';

$where_clauses = ["k.guru_id = ?"];
$params = [$guru_id];

if ($filter_periode) {
    $where_clauses[] = "k.periode_id = ?";
    $params[] = $filter_periode;
}
if ($filter_status) {
    $where_clauses[] = "k.status = ?";
    $params[] = $filter_status;
}

$where_sql = implode(" AND ", $where_clauses);

$query = "
    SELECT s.id, s.nis, s.nama_lengkap, j.nama_jurusan, t.nama_perusahaan, pp.tahun_ajaran as periode,
        (SELECT COUNT(*) FROM logbook WHERE siswa_id=s.id) as total_logbook,
        (SELECT COUNT(*) FROM logbook WHERE siswa_id=s.id AND status='disetujui') as disetujui,
        (SELECT COUNT(*) FROM absensi WHERE siswa_id=s.id AND status='hadir') as hadir,
        (SELECT nilai_akhir FROM penilaian WHERE siswa_id=s.id LIMIT 1) as nilai_akhir,
        (SELECT predikat FROM penilaian WHERE siswa_id=s.id LIMIT 1) as predikat
    FROM siswa s
    JOIN jurusan j ON s.jurusan_id = j.id
    JOIN penempatan_pkl p ON s.id = p.siswa_id
    JOIN kelompok_pkl k ON p.kelompok_id = k.id
    JOIN tempat_pkl t ON k.tempat_id = t.id
    JOIN periode_pkl pp ON k.periode_id = pp.id
    WHERE $where_sql
    ORDER BY pp.tahun_ajaran DESC, s.nama_lengkap ASC
";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$laporan = $stmt->fetchAll();

$total_students = count($laporan);
$total_nilai = 0;
$has_nilai = 0;

foreach($laporan as $l) {
    if($l['nilai_akhir']) {
        $total_nilai += $l['nilai_akhir'];
        $has_nilai++;
    }
}
$rata_nilai = $has_nilai > 0 ? $total_nilai / $has_nilai : 0;

include '../../includes/header.php';
?>

<style>
@media print {
    body * {
        visibility: hidden;
    }
    .print-area, .print-area * {
        visibility: visible;
    }
    .print-area {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }
    .no-print {
        display: none !important;
    }
    .card {
        border: none !important;
        box-shadow: none !important;
    }
    .card-header {
        background-color: transparent !important;
        color: black !important;
        border-bottom: 2px solid black !important;
    }
}
</style>

<div class="container-fluid mt-4">
    <div class="card mb-4 no-print" style="border-radius: 3px;">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Periode</label>
                    <select name="periode" class="form-select">
                        <option value="">Semua Periode</option>
                        <?php foreach($periodes as $p): ?>
                            <option value="<?= $p['id'] ?>" <?= $filter_periode == $p['id'] ? 'selected' : '' ?>><?= htmlspecialchars($p['tahun_ajaran']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Status Kelompok</label>
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="aktif" <?= $filter_status == 'aktif' ? 'selected' : '' ?>>Aktif</option>
                        <option value="selesai" <?= $filter_status == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                    </select>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">Filter</button>
                    <a href="index.php" class="btn btn-secondary me-2">Reset</a>
                    <button type="button" class="btn btn-success" onclick="window.print()">Cetak Laporan</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card print-area" style="border-radius: 3px;">
        <div class="card-header" style="background:#343a40; color:white;">
            <h5 class="mb-0 text-center">Laporan Siswa Bimbingan PKL</h5>
        </div>
        <div class="card-body">
            
            <div class="row mb-4">
                <div class="col-6">
                    <p class="mb-1"><strong>Total Siswa Bimbingan:</strong> <?= $total_students ?></p>
                    <p class="mb-1"><strong>Rata-rata Nilai Akhir:</strong> <?= number_format($rata_nilai, 2) ?></p>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>NIS</th>
                            <th>Nama</th>
                            <th>Jurusan</th>
                            <th>Tempat PKL</th>
                            <th>Periode</th>
                            <th>Logbook (Disetujui/Total)</th>
                            <th>Hadir</th>
                            <th>Nilai Akhir</th>
                            <th>Predikat</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($laporan as $index => $l): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars($l['nis']) ?></td>
                            <td><?= htmlspecialchars($l['nama_lengkap']) ?></td>
                            <td><?= htmlspecialchars($l['nama_jurusan']) ?></td>
                            <td><?= htmlspecialchars($l['nama_perusahaan']) ?></td>
                            <td><?= htmlspecialchars($l['periode']) ?></td>
                            <td><?= $l['disetujui'] ?> / <?= $l['total_logbook'] ?></td>
                            <td><?= $l['hadir'] ?></td>
                            <td><?= $l['nilai_akhir'] ? number_format($l['nilai_akhir'], 2) : '-' ?></td>
                            <td>
                                <?php if($l['predikat']): ?>
                                    <strong><?= htmlspecialchars($l['predikat']) ?></strong>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if(empty($laporan)): ?>
                        <tr>
                            <td colspan="10" class="text-center">Tidak ada data laporan.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="mt-5 d-none d-print-block">
                <div class="row">
                    <div class="col-8"></div>
                    <div class="col-4 text-center">
                        <p>Bombana, <?= date('d F Y') ?></p>
                        <p>Guru Pembimbing,</p>
                        <br><br><br>
                        <p>_______________________</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>







