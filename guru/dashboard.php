<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
checkRole('guru');
$guru_id = $_SESSION['guru_id'];

$stmtSiswa = $pdo->prepare("SELECT COUNT(DISTINCT p.siswa_id) FROM kelompok_pkl k JOIN penempatan_pkl p ON k.id=p.kelompok_id WHERE k.guru_id=?");
$stmtSiswa->execute([$guru_id]);
$total_siswa = (int)$stmtSiswa->fetchColumn();

$stmtStats = $pdo->prepare("SELECT SUM(l.status='menunggu') AS menunggu, SUM(l.status='disetujui') AS disetujui, SUM(l.status='ditolak') AS ditolak FROM logbook l JOIN penempatan_pkl p ON l.siswa_id=p.siswa_id JOIN kelompok_pkl k ON p.kelompok_id=k.id WHERE k.guru_id=?");
$stmtStats->execute([$guru_id]);
$stats = $stmtStats->fetch();
$menunggu = (int)($stats['menunggu'] ?? 0);
$disetujui = (int)($stats['disetujui'] ?? 0);
$ditolak = (int)($stats['ditolak'] ?? 0);

$pending = $pdo->prepare("SELECT l.id, l.tanggal, l.kegiatan, s.nama_lengkap AS nama_siswa, t.nama_perusahaan FROM logbook l JOIN siswa s ON l.siswa_id=s.id JOIN penempatan_pkl p ON p.siswa_id=s.id JOIN kelompok_pkl k ON p.kelompok_id=k.id JOIN tempat_pkl t ON k.tempat_id=t.id WHERE k.guru_id=? AND l.status='menunggu' ORDER BY l.tanggal ASC LIMIT 10");
$pending->execute([$guru_id]);
$pendingList = $pending->fetchAll();

include '../includes/header.php';
?>

<div class="row g-3 g-md-5 mb-5 mb-xl-8">
    <div class="col-6 col-lg-3">
        <div class="card bg-light-primary hoverable card-xl-stretch mb-xl-8">
            <div class="card-body p-4 p-md-6">
                <i class="fas fa-users text-primary fs-2x fs-md-3x"></i>
                <div class="text-gray-900 fw-bolder fs-1 fs-md-2 mb-1 mt-3"><?= $total_siswa ?></div>
                <div class="fw-bold text-gray-500 fs-7">Siswa Bimbingan</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card bg-light-warning hoverable card-xl-stretch mb-xl-8">
            <div class="card-body p-4 p-md-6">
                <i class="fas fa-clock text-warning fs-2x fs-md-3x"></i>
                <div class="text-gray-900 fw-bolder fs-1 fs-md-2 mb-1 mt-3"><?= $menunggu ?></div>
                <div class="fw-bold text-gray-500 fs-7">Menunggu Validasi</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card bg-light-success hoverable card-xl-stretch mb-xl-8">
            <div class="card-body p-4 p-md-6">
                <i class="fas fa-check-circle text-success fs-2x fs-md-3x"></i>
                <div class="text-gray-900 fw-bolder fs-1 fs-md-2 mb-1 mt-3"><?= $disetujui ?></div>
                <div class="fw-bold text-gray-500 fs-7">Logbook Disetujui</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card bg-light-danger hoverable card-xl-stretch mb-xl-8">
            <div class="card-body p-4 p-md-6">
                <i class="fas fa-times-circle text-danger fs-2x fs-md-3x"></i>
                <div class="text-gray-900 fw-bolder fs-1 fs-md-2 mb-1 mt-3"><?= $ditolak ?></div>
                <div class="fw-bold text-gray-500 fs-7">Logbook Ditolak</div>
            </div>
        </div>
    </div>
</div>

<div class="card card-xl-stretch mb-5 mb-xl-8">
    <div class="card-header border-0 pt-5">
        <h3 class="card-title align-items-start flex-column">
            <span class="card-label fw-bolder fs-3 mb-1">Menunggu Validasi</span>
            <span class="text-muted mt-1 fw-bold fs-7">Logbook siswa yang belum divalidasi</span>
        </h3>
        <div class="card-toolbar">
            <a href="<?= $base_url ?>/guru/logbook/index.php" class="btn btn-sm btn-light-primary">
                Lihat Semua
            </a>
        </div>
    </div>
    <div class="card-body py-3">
        <div class="table-responsive">
            <table class="table align-middle table-row-dashed fs-6 gy-5 init-datatable">
                <thead>
                            <tr class="text-start text-gray-800 fw-bolder fs-7 text-uppercase gs-0">
                        <th>Siswa</th>
                        <th>Tempat PKL</th>
                        <th>Tanggal</th>
                        <th>Kegiatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($pendingList): foreach ($pendingList as $lb): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="symbol symbol-45px me-5">
                                        <span class="symbol-label bg-light-primary text-primary fw-bold"><?= substr($lb['nama_siswa'],0,1) ?></span>
                                    </div>
                                    <div class="d-flex justify-content-start flex-column">
                                        <span class="text-dark fw-bolder fs-6"><?= htmlspecialchars($lb['nama_siswa']) ?></span>
                                    </div>
                                </div>
                            </td>
                            <td><span class="text-dark fw-bolder d-block fs-6"><?= htmlspecialchars($lb['nama_perusahaan']) ?></span></td>
                            <td><span class="text-muted fw-bold d-block fs-7"><?= date('d M Y', strtotime($lb['tanggal'])) ?></span></td>
                            <td><span class="text-muted fw-bold d-block fs-7" style="max-width:250px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;"><?= htmlspecialchars($lb['kegiatan']) ?></span></td>
                            <td>
                                <a href="<?= $base_url ?>/guru/logbook/detail.php?id=<?= $lb['id'] ?>" class="btn btn-sm btn-light-success">
                                    <i class="fas fa-check-double"></i> Validasi
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; else: ?>
                        <tr><td colspan="5" class="text-center text-muted py-10">Tidak ada logbook yang menunggu validasi</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>




