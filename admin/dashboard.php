<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
checkRole('admin');

$total_siswa    = (int)$pdo->query("SELECT COUNT(*) FROM siswa")->fetchColumn();
$total_guru     = (int)$pdo->query("SELECT COUNT(*) FROM guru")->fetchColumn();
$total_tempat   = (int)$pdo->query("SELECT COUNT(*) FROM tempat_pkl")->fetchColumn();
$total_kelompok = (int)$pdo->query("SELECT COUNT(*) FROM kelompok_pkl")->fetchColumn();
$total_logbook  = (int)$pdo->query("SELECT COUNT(*) FROM logbook")->fetchColumn();
$total_menunggu = (int)$pdo->query("SELECT COUNT(*) FROM logbook WHERE status='menunggu'")->fetchColumn();
$total_disetujui= (int)$pdo->query("SELECT COUNT(*) FROM logbook WHERE status='disetujui'")->fetchColumn();
$total_ditolak  = (int)$pdo->query("SELECT COUNT(*) FROM logbook WHERE status='ditolak'")->fetchColumn();
$total_aktif    = (int)$pdo->query("SELECT COUNT(*) FROM kelompok_pkl WHERE status='aktif'")->fetchColumn();
$total_selesai  = (int)$pdo->query("SELECT COUNT(*) FROM kelompok_pkl WHERE status='selesai'")->fetchColumn();

$logbooks = $pdo->query("
    SELECT l.id, l.tanggal, l.status, s.nama_lengkap AS nama_siswa, g.nama_guru
    FROM logbook l
    JOIN siswa s ON l.siswa_id = s.id
    LEFT JOIN penempatan_pkl p ON p.siswa_id = s.id
    LEFT JOIN kelompok_pkl k ON p.kelompok_id = k.id
    LEFT JOIN guru g ON k.guru_id = g.id
    ORDER BY l.created_at DESC LIMIT 8
")->fetchAll();

include '../includes/header.php';
?>

<!-- Stat Cards Row 1 -->
<div class="row g-3 g-md-5 mb-5 mb-xl-8">
    <div class="col-6 col-lg-3">
        <div class="card bg-light-primary hoverable card-xl-stretch mb-xl-8">
            <div class="card-body p-4 p-md-6">
                <i class="fas fa-user-graduate text-primary fs-2x fs-md-3x"></i>
                <div class="text-gray-900 fw-bolder fs-1 fs-md-2 mb-1 mt-3"><?= $total_siswa ?></div>
                <div class="fw-bold text-gray-500 fs-7">Total Siswa</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card bg-light-success hoverable card-xl-stretch mb-xl-8">
            <div class="card-body p-4 p-md-6">
                <i class="fas fa-chalkboard-teacher text-success fs-2x fs-md-3x"></i>
                <div class="text-gray-900 fw-bolder fs-1 fs-md-2 mb-1 mt-3"><?= $total_guru ?></div>
                <div class="fw-bold text-gray-500 fs-7">Guru Pembimbing</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card bg-light-warning hoverable card-xl-stretch mb-xl-8">
            <div class="card-body p-4 p-md-6">
                <i class="fas fa-building text-warning fs-2x fs-md-3x"></i>
                <div class="text-gray-900 fw-bolder fs-1 fs-md-2 mb-1 mt-3"><?= $total_tempat ?></div>
                <div class="fw-bold text-gray-500 fs-7">Tempat PKL</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card bg-light-info hoverable card-xl-stretch mb-xl-8">
            <div class="card-body p-4 p-md-6">
                <i class="fas fa-users text-info fs-2x fs-md-3x"></i>
                <div class="text-gray-900 fw-bolder fs-1 fs-md-2 mb-1 mt-3"><?= $total_kelompok ?></div>
                <div class="fw-bold text-gray-500 fs-7">Kelompok PKL</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-5 g-xl-8">
    <!-- Logbook Terbaru -->
    <div class="col-xl-8">
        <div class="card card-xl-stretch mb-5 mb-xl-8">
            <div class="card-header border-0 pt-5">
                <h3 class="card-title align-items-start flex-column">
                    <span class="card-label fw-bolder fs-3 mb-1">Logbook Terbaru</span>
                    <span class="text-muted mt-1 fw-bold fs-7">Aktivitas siswa terbaru di lapangan</span>
                </h3>
                <div class="card-toolbar">
                    <a href="<?= $base_url ?>/admin/laporan/index.php" class="btn btn-sm btn-light-primary">
                        <i class="fas fa-print"></i> Cetak Laporan
                    </a>
                </div>
            </div>
            <div class="card-body py-3">
                <div class="table-responsive">
                    <table class="table align-middle table-row-dashed fs-6 gy-5 init-datatable">
                        <thead>
                            <tr class="text-start text-gray-800 fw-bolder fs-7 text-uppercase gs-0">
                                <th>Siswa</th>
                                <th>Guru Pembimbing</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($logbooks): foreach ($logbooks as $lb): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="symbol symbol-45px me-5">
                                                <span class="symbol-label bg-light-primary text-primary fw-bold"><?= substr($lb['nama_siswa'],0,1) ?></span>
                                            </div>
                                            <div class="d-flex justify-content-start flex-column">
                                                <a href="#" class="text-dark fw-bolder text-hover-primary fs-6"><?= htmlspecialchars($lb['nama_siswa']) ?></a>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="text-dark fw-bolder d-block fs-6"><?= htmlspecialchars($lb['nama_guru'] ?? '—') ?></span>
                                    </td>
                                    <td>
                                        <span class="text-muted fw-bold d-block fs-7"><?= date('d M Y', strtotime($lb['tanggal'])) ?></span>
                                    </td>
                                    <td>
                                        <?php if ($lb['status']==='menunggu'): ?>
                                            <span class="badge badge-light-warning">Menunggu</span>
                                        <?php elseif ($lb['status']==='disetujui'): ?>
                                            <span class="badge badge-light-success">Disetujui</span>
                                        <?php else: ?>
                                            <span class="badge badge-light-danger">Ditolak</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; else: ?>
                                <tr><td colspan="4" class="text-center text-muted py-10">Belum ada data logbook</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Rekap & Quick Links -->
    <div class="col-xl-4">
        <div class="card card-xl-stretch mb-5 mb-xl-8">
            <div class="card-header border-0 pt-5">
                <h3 class="card-title align-items-start flex-column">
                    <span class="card-label fw-bolder fs-3 mb-1">Status Logbook</span>
                </h3>
            </div>
            <div class="card-body">
                <div class="d-flex flex-stack mt-auto bd-highlight">
                    <div class="d-flex align-items-center me-3">
                        <div class="symbol symbol-50px me-3">
                            <span class="symbol-label bg-light-success"><i class="fas fa-check text-success"></i></span>
                        </div>
                        <div class="fw-bold text-gray-800">Disetujui</div>
                    </div>
                    <div class="fs-4 fw-bolder text-success"><?= $total_disetujui ?></div>
                </div>
                <div class="separator separator-dashed my-4"></div>
                <div class="d-flex flex-stack mt-auto bd-highlight">
                    <div class="d-flex align-items-center me-3">
                        <div class="symbol symbol-50px me-3">
                            <span class="symbol-label bg-light-warning"><i class="fas fa-clock text-warning"></i></span>
                        </div>
                        <div class="fw-bold text-gray-800">Menunggu</div>
                    </div>
                    <div class="fs-4 fw-bolder text-warning"><?= $total_menunggu ?></div>
                </div>
                <div class="separator separator-dashed my-4"></div>
                <div class="d-flex flex-stack mt-auto bd-highlight">
                    <div class="d-flex align-items-center me-3">
                        <div class="symbol symbol-50px me-3">
                            <span class="symbol-label bg-light-danger"><i class="fas fa-times text-danger"></i></span>
                        </div>
                        <div class="fw-bold text-gray-800">Ditolak</div>
                    </div>
                    <div class="fs-4 fw-bolder text-danger"><?= $total_ditolak ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>




