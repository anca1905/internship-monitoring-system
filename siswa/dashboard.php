<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
checkRole('siswa');
$siswa_id = $_SESSION['siswa_id'];

$stmtInfo = $pdo->prepare("SELECT t.nama_perusahaan, t.pembimbing_lapangan, g.nama_guru, pp.tanggal_mulai, pp.tanggal_selesai, pp.tahun_ajaran, k.status FROM penempatan_pkl pm JOIN kelompok_pkl k ON pm.kelompok_id=k.id JOIN tempat_pkl t ON k.tempat_id=t.id JOIN guru g ON k.guru_id=g.id JOIN periode_pkl pp ON k.periode_id=pp.id WHERE pm.siswa_id=? AND k.status='aktif' LIMIT 1");
$stmtInfo->execute([$siswa_id]);
$infoPkl = $stmtInfo->fetch();

$stmtStats = $pdo->prepare("SELECT COUNT(*) AS total, SUM(status='menunggu') AS menunggu, SUM(status='disetujui') AS disetujui, SUM(status='ditolak') AS ditolak FROM logbook WHERE siswa_id=?");
$stmtStats->execute([$siswa_id]);
$stats = $stmtStats->fetch();

$stmtAbs = $pdo->prepare("SELECT SUM(status='hadir') AS hadir, SUM(status='izin') AS izin, SUM(status='sakit') AS sakit, SUM(status='alpa') AS alpa FROM absensi WHERE siswa_id=?");
$stmtAbs->execute([$siswa_id]);
$abs = $stmtAbs->fetch();

$stmtLog = $pdo->prepare("SELECT id, tanggal, jam_mulai, jam_selesai, kegiatan, status, catatan_guru FROM logbook WHERE siswa_id=? ORDER BY tanggal DESC LIMIT 6");
$stmtLog->execute([$siswa_id]);
$logbooks = $stmtLog->fetchAll();

include '../includes/header.php';
?>

<!-- Stat Cards -->
<div class="row g-3 g-md-5 mb-5 mb-xl-8">
    <div class="col-6 col-lg-3">
        <div class="card bg-light-primary hoverable card-xl-stretch mb-xl-8">
            <div class="card-body p-4 p-md-6">
                <i class="fas fa-book text-primary fs-2x fs-md-3x"></i>
                <div class="text-gray-900 fw-bolder fs-1 fs-md-2 mb-1 mt-3"><?= $stats['total'] ?? 0 ?></div>
                <div class="fw-bold text-gray-500 fs-7">Total Logbook</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card bg-light-warning hoverable card-xl-stretch mb-xl-8">
            <div class="card-body p-4 p-md-6">
                <i class="fas fa-clock text-warning fs-2x fs-md-3x"></i>
                <div class="text-gray-900 fw-bolder fs-1 fs-md-2 mb-1 mt-3"><?= $stats['menunggu'] ?? 0 ?></div>
                <div class="fw-bold text-gray-500 fs-7">Menunggu Validasi</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card bg-light-success hoverable card-xl-stretch mb-xl-8">
            <div class="card-body p-4 p-md-6">
                <i class="fas fa-check-circle text-success fs-2x fs-md-3x"></i>
                <div class="text-gray-900 fw-bolder fs-1 fs-md-2 mb-1 mt-3"><?= $stats['disetujui'] ?? 0 ?></div>
                <div class="fw-bold text-gray-500 fs-7">Disetujui</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card bg-light-info hoverable card-xl-stretch mb-xl-8">
            <div class="card-body p-4 p-md-6">
                <i class="fas fa-calendar-check text-info fs-2x fs-md-3x"></i>
                <div class="text-gray-900 fw-bolder fs-1 fs-md-2 mb-1 mt-3"><?= $abs['hadir'] ?? 0 ?></div>
                <div class="fw-bold text-gray-500 fs-7">Hari Hadir</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-5 g-xl-8">
    <div class="col-xl-4">
        <!-- Info PKL -->
        <div class="card card-xl-stretch mb-5 mb-xl-8">
            <div class="card-header border-0 pt-5">
                <h3 class="card-title align-items-start flex-column">
                    <span class="card-label fw-bolder fs-3 mb-1">Informasi PKL</span>
                </h3>
            </div>
            <div class="card-body">
                <?php if ($infoPkl): ?>
                    <div class="d-flex align-items-center mb-7">
                        <div class="symbol symbol-50px me-5">
                            <span class="symbol-label bg-light-primary"><i class="fas fa-building text-primary fs-3"></i></span>
                        </div>
                        <div class="d-flex flex-column">
                            <span class="text-muted fw-bold fs-7 text-uppercase">Tempat PKL</span>
                            <span class="text-dark fw-bolder fs-6"><?= htmlspecialchars($infoPkl['nama_perusahaan']) ?></span>
                        </div>
                    </div>
                    <div class="d-flex align-items-center mb-7">
                        <div class="symbol symbol-50px me-5">
                            <span class="symbol-label bg-light-success"><i class="fas fa-chalkboard-teacher text-success fs-3"></i></span>
                        </div>
                        <div class="d-flex flex-column">
                            <span class="text-muted fw-bold fs-7 text-uppercase">Guru Pembimbing</span>
                            <span class="text-dark fw-bolder fs-6"><?= htmlspecialchars($infoPkl['nama_guru']) ?></span>
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="symbol symbol-50px me-5">
                            <span class="symbol-label bg-light-info"><i class="fas fa-calendar-alt text-info fs-3"></i></span>
                        </div>
                        <div class="d-flex flex-column">
                            <span class="text-muted fw-bold fs-7 text-uppercase">Periode (<?= htmlspecialchars($infoPkl['tahun_ajaran']) ?>)</span>
                            <span class="text-dark fw-bolder fs-6"><?= date('d M Y', strtotime($infoPkl['tanggal_mulai'])) ?> s/d <?= date('d M Y', strtotime($infoPkl['tanggal_selesai'])) ?></span>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-exclamation-triangle text-warning fs-3x mb-3"></i>
                        <div class="text-muted fs-6">Anda belum ditempatkan pada kelompok PKL aktif.</div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Rekap Absensi -->
        <div class="card card-xl-stretch mb-5 mb-xl-8">
            <div class="card-header border-0 pt-5">
                <h3 class="card-title align-items-start flex-column">
                    <span class="card-label fw-bolder fs-3 mb-1">Rekap Absensi</span>
                </h3>
            </div>
            <div class="card-body">
                <div class="d-flex flex-stack mb-5">
                    <div class="d-flex align-items-center me-3">
                        <span class="bullet bullet-vertical h-30px bg-success me-3"></span>
                        <div class="fw-bold text-gray-800 fs-6">Hadir</div>
                    </div>
                    <div class="fs-4 fw-bolder text-success"><?= $abs['hadir'] ?? 0 ?> hari</div>
                </div>
                <div class="d-flex flex-stack mb-5">
                    <div class="d-flex align-items-center me-3">
                        <span class="bullet bullet-vertical h-30px bg-primary me-3"></span>
                        <div class="fw-bold text-gray-800 fs-6">Izin</div>
                    </div>
                    <div class="fs-4 fw-bolder text-primary"><?= $abs['izin'] ?? 0 ?> hari</div>
                </div>
                <div class="d-flex flex-stack mb-5">
                    <div class="d-flex align-items-center me-3">
                        <span class="bullet bullet-vertical h-30px bg-warning me-3"></span>
                        <div class="fw-bold text-gray-800 fs-6">Sakit</div>
                    </div>
                    <div class="fs-4 fw-bolder text-warning"><?= $abs['sakit'] ?? 0 ?> hari</div>
                </div>
                <div class="d-flex flex-stack">
                    <div class="d-flex align-items-center me-3">
                        <span class="bullet bullet-vertical h-30px bg-danger me-3"></span>
                        <div class="fw-bold text-gray-800 fs-6">Alpa</div>
                    </div>
                    <div class="fs-4 fw-bolder text-danger"><?= $abs['alpa'] ?? 0 ?> hari</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Logbook Terbaru -->
    <div class="col-xl-8">
        <div class="card card-xl-stretch mb-5 mb-xl-8">
            <div class="card-header border-0 pt-5">
                <h3 class="card-title align-items-start flex-column">
                    <span class="card-label fw-bolder fs-3 mb-1">Logbook Terbaru</span>
                </h3>
                <?php if ($infoPkl): ?>
                <div class="card-toolbar">
                    <a href="<?= $base_url ?>/siswa/logbook/index.php" class="btn btn-sm btn-light-primary">
                        <i class="fas fa-plus"></i> Isi Logbook Hari Ini
                    </a>
                </div>
                <?php endif; ?>
            </div>
            <div class="card-body py-3">
                <div class="table-responsive">
                    <table class="table align-middle table-row-dashed fs-6 gy-5 init-datatable">
                        <thead>
                            <tr class="text-start text-gray-800 fw-bolder fs-7 text-uppercase gs-0">
                                <th>Tanggal & Waktu</th>
                                <th>Kegiatan</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($logbooks): foreach ($logbooks as $lb): ?>
                                <tr>
                                    <td>
                                        <span class="text-dark fw-bolder d-block fs-6"><?= date('d M Y', strtotime($lb['tanggal'])) ?></span>
                                        <span class="text-muted fw-bold d-block fs-7"><?= date('H:i', strtotime($lb['jam_mulai'])) ?>–<?= date('H:i', strtotime($lb['jam_selesai'])) ?></span>
                                    </td>
                                    <td>
                                        <span class="text-muted fw-bold d-block fs-6" style="max-width:300px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;"><?= htmlspecialchars($lb['kegiatan']) ?></span>
                                    </td>
                                    <td>
                                        <?php if ($lb['status']==='menunggu'): ?>
                                            <span class="badge badge-light-warning">Menunggu</span>
                                        <?php elseif ($lb['status']==='disetujui'): ?>
                                            <span class="badge badge-light-success">Disetujui</span>
                                        <?php else: ?>
                                            <span class="badge badge-light-danger" title="<?= htmlspecialchars($lb['catatan_guru']) ?>">Ditolak</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; else: ?>
                                <tr><td colspan="3" class="text-center text-muted py-10">Belum ada logbook</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>




