<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';
checkRole('guru');
$guru_id = $_SESSION['guru_id'];

// Get students for filter
$stmtSiswa = $pdo->prepare("
    SELECT s.id, s.nama_lengkap 
    FROM siswa s
    JOIN penempatan_pkl p ON s.id = p.siswa_id
    JOIN kelompok_pkl k ON p.kelompok_id = k.id
    WHERE k.guru_id = ?
");
$stmtSiswa->execute([$guru_id]);
$students = $stmtSiswa->fetchAll();

// Build query for absensi
$where_clauses = ["k.guru_id = ?"];
$params = [$guru_id];

$filter_siswa = $_GET['siswa_id'] ?? '';
$filter_status = $_GET['status'] ?? '';
$filter_bulan = $_GET['bulan'] ?? '';

if ($filter_siswa) {
    $where_clauses[] = "s.id = ?";
    $params[] = $filter_siswa;
}
if ($filter_status) {
    $where_clauses[] = "a.status = ?";
    $params[] = $filter_status;
}
if ($filter_bulan) {
    $where_clauses[] = "DATE_FORMAT(a.tanggal, '%Y-%m') = ?";
    $params[] = $filter_bulan;
}

$where_sql = implode(" AND ", $where_clauses);

$query = "
    SELECT a.id, a.tanggal, a.jam_masuk, a.status, a.keterangan, s.nama_lengkap
    FROM absensi a
    JOIN siswa s ON a.siswa_id = s.id
    JOIN penempatan_pkl p ON s.id = p.siswa_id
    JOIN kelompok_pkl k ON p.kelompok_id = k.id
    WHERE $where_sql
    ORDER BY a.tanggal DESC, a.jam_masuk DESC
";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$absensi_list = $stmt->fetchAll();

// Summary counts
$summaryQuery = "
    SELECT a.status, COUNT(*) as count
    FROM absensi a
    JOIN siswa s ON a.siswa_id = s.id
    JOIN penempatan_pkl p ON s.id = p.siswa_id
    JOIN kelompok_pkl k ON p.kelompok_id = k.id
    WHERE k.guru_id = ?
    GROUP BY a.status
";
$stmtSum = $pdo->prepare($summaryQuery);
$stmtSum->execute([$guru_id]);
$counts = ['hadir' => 0, 'izin' => 0, 'sakit' => 0, 'alpa' => 0];
while($row = $stmtSum->fetch()) {
    $counts[$row['status']] = $row['count'];
}

include '../../includes/header.php';
?>

<!-- Summary Cards -->
<div class="row g-5 g-xl-8 mb-5">
    <div class="col-xl-3 col-6">
        <div class="card bg-light-success card-xl-stretch mb-xl-8">
            <div class="card-body">
                <i class="fas fa-check-circle text-success fs-2x mb-3"></i>
                <div class="text-gray-900 fw-bolder fs-2 mb-1"><?= $counts['hadir'] ?></div>
                <div class="fw-bold text-gray-500">Hadir</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-6">
        <div class="card bg-light-primary card-xl-stretch mb-xl-8">
            <div class="card-body">
                <i class="fas fa-info-circle text-primary fs-2x mb-3"></i>
                <div class="text-gray-900 fw-bolder fs-2 mb-1"><?= $counts['izin'] ?></div>
                <div class="fw-bold text-gray-500">Izin</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-6">
        <div class="card bg-light-warning card-xl-stretch mb-xl-8">
            <div class="card-body">
                <i class="fas fa-notes-medical text-warning fs-2x mb-3"></i>
                <div class="text-gray-900 fw-bolder fs-2 mb-1"><?= $counts['sakit'] ?></div>
                <div class="fw-bold text-gray-500">Sakit</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-6">
        <div class="card bg-light-danger card-xl-stretch mb-xl-8">
            <div class="card-body">
                <i class="fas fa-times-circle text-danger fs-2x mb-3"></i>
                <div class="text-gray-900 fw-bolder fs-2 mb-1"><?= $counts['alpa'] ?></div>
                <div class="fw-bold text-gray-500">Alpa</div>
            </div>
        </div>
    </div>
</div>

<div class="card mb-5 mb-xl-8">
    <div class="card-header border-0 pt-5">
        <h3 class="card-title align-items-start flex-column">
            <span class="card-label fw-bolder fs-3 mb-1">Rekap Absensi Siswa</span>
            <span class="text-muted mt-1 fw-bold fs-7">Seluruh absensi siswa bimbingan</span>
        </h3>
    </div>
    <div class="card-body py-3">
        <!-- Filter Form -->
        <form method="GET" class="row g-3 mb-5 align-items-end">
            <div class="col-md-3">
                <label class="form-label fw-bold">Siswa</label>
                <select name="siswa_id" class="form-select">
                    <option value="">Semua Siswa</option>
                    <?php foreach($students as $st): ?>
                        <option value="<?= $st['id'] ?>" <?= $filter_siswa == $st['id'] ? 'selected' : '' ?>><?= htmlspecialchars($st['nama_lengkap']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold">Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="hadir" <?= $filter_status == 'hadir' ? 'selected' : '' ?>>Hadir</option>
                    <option value="izin" <?= $filter_status == 'izin' ? 'selected' : '' ?>>Izin</option>
                    <option value="sakit" <?= $filter_status == 'sakit' ? 'selected' : '' ?>>Sakit</option>
                    <option value="alpa" <?= $filter_status == 'alpa' ? 'selected' : '' ?>>Alpa</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold">Bulan</label>
                <input type="month" name="bulan" class="form-control" value="<?= htmlspecialchars($filter_bulan) ?>">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary me-2">Filter</button>
                <a href="index.php" class="btn btn-light">Reset</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table align-middle table-row-dashed fs-6 gy-5 init-datatable">
                <thead>
                    <tr class="text-start text-gray-800 fw-bolder fs-7 text-uppercase gs-0">
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Nama Siswa</th>
                        <th>Jam Masuk</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($absensi_list)): ?>
                        <?php foreach ($absensi_list as $index => $a): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= date('d-m-Y', strtotime($a['tanggal'])) ?></td>
                            <td><span class="fw-bolder text-dark"><?= htmlspecialchars($a['nama_lengkap']) ?></span></td>
                            <td><?= htmlspecialchars($a['jam_masuk'] ?: '-') ?></td>
                            <td>
                                <?php 
                                $badgeClass = 'badge-light-secondary';
                                if($a['status'] == 'hadir') $badgeClass = 'badge-light-success';
                                elseif($a['status'] == 'izin') $badgeClass = 'badge-light-primary';
                                elseif($a['status'] == 'sakit') $badgeClass = 'badge-light-warning';
                                elseif($a['status'] == 'alpa') $badgeClass = 'badge-light-danger';
                                ?>
                                <span class="badge <?= $badgeClass ?> text-uppercase"><?= htmlspecialchars($a['status']) ?></span>
                            </td>
                            <td><?= htmlspecialchars($a['keterangan'] ?? '-') ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
