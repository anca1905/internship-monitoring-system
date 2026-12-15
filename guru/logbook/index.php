<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';
checkRole('guru');

$guru_id = $_SESSION['guru_id'];
$status_filter = $_GET['status'] ?? 'menunggu';

$valid_statuses = ['menunggu', 'disetujui', 'ditolak'];
if (!in_array($status_filter, $valid_statuses)) $status_filter = 'menunggu';

$stmt = $pdo->prepare("
    SELECT l.id, l.tanggal, l.jam_mulai, l.jam_selesai, l.kegiatan, l.status, l.catatan_guru,
           s.nama_lengkap AS nama_siswa, s.nis, t.nama_perusahaan
    FROM logbook l
    JOIN siswa s ON l.siswa_id = s.id
    JOIN penempatan_pkl p ON l.siswa_id = p.siswa_id
    JOIN kelompok_pkl k ON p.kelompok_id = k.id
    JOIN tempat_pkl t ON k.tempat_id = t.id
    WHERE k.guru_id = ? AND l.status = ?
    ORDER BY l.tanggal DESC
");
$stmt->execute([$guru_id, $status_filter]);
$logbooks = $stmt->fetchAll();

// Counts for tabs
$counts = [];
foreach (['menunggu', 'disetujui', 'ditolak'] as $s) {
    $cst = $pdo->prepare("SELECT COUNT(*) FROM logbook l JOIN penempatan_pkl p ON l.siswa_id=p.siswa_id JOIN kelompok_pkl k ON p.kelompok_id=k.id WHERE k.guru_id=? AND l.status=?");
    $cst->execute([$guru_id, $s]);
    $counts[$s] = $cst->fetchColumn();
}

include '../../includes/header.php';
?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= $base_url ?>/guru/dashboard.php">Dashboard</a></li>
        <li class="breadcrumb-item active">Validasi Logbook</li>
    </ol>
</nav>

<div class="card shadow-sm mb-5 mb-xl-8">
    <div class="card-header border-0 pt-5 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <h3 class="card-title fw-bolder fs-3 text-dark mb-0">
            <i class="fas fa-book-open me-2 text-primary"></i>Validasi Logbook Siswa
        </h3>
        <div class="d-flex flex-wrap gap-2">
            <?php
            $btnMap = [
                'menunggu'  => ['warning', 'text-dark', 'Menunggu'],
                'disetujui' => ['success', 'text-white', 'Disetujui'],
                'ditolak'   => ['danger', 'text-white', 'Ditolak'],
            ];
            foreach ($btnMap as $s => [$col, $txtcol, $lbl]): ?>
                <a href="?status=<?= $s ?>" class="btn btn-sm btn-<?= $status_filter === $s ? $col : "outline-$col" ?>">
                    <?= $lbl ?> <span class="badge bg-light text-dark ms-1"><?= $counts[$s] ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="card-body py-3">
        <div class="table-responsive">
        <table class="table align-middle table-row-dashed fs-6 gy-5 init-datatable">
            <thead>
                            <tr class="text-start text-gray-800 fw-bolder fs-7 text-uppercase gs-0">
                    <th>No</th>
                    <th>NIS</th>
                    <th>Nama Siswa</th>
                    <th>Tempat PKL</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Kegiatan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($logbooks) > 0): ?>
                    <?php foreach ($logbooks as $k => $lb): ?>
                        <tr>
                            <td><?= $k + 1 ?></td>
                            <td><?= htmlspecialchars($lb['nis']) ?></td>
                            <td><?= htmlspecialchars($lb['nama_siswa']) ?></td>
                            <td><?= htmlspecialchars($lb['nama_perusahaan']) ?></td>
                            <td><?= date('d/m/Y', strtotime($lb['tanggal'])) ?></td>
                            <td><?= date('H:i', strtotime($lb['jam_mulai'])) ?>–<?= date('H:i', strtotime($lb['jam_selesai'])) ?></td>
                            <td><?= htmlspecialchars(mb_substr($lb['kegiatan'], 0, 40)) ?>...</td>
                            <td>
                                <?php if ($lb['status'] === 'menunggu'): ?>
                                    <span class="badge bg-warning text-dark">Menunggu</span>
                                <?php elseif ($lb['status'] === 'disetujui'): ?>
                                    <span class="badge bg-success">Disetujui</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Ditolak</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-primary" onclick="bukaDetail(<?= $lb['id'] ?>)">
                                    <i class="fas fa-eye"></i> Detail & Validasi
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="9" class="text-center text-muted py-4">Tidak ada logbook dengan status ini.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Detail Logbook -->
<div class="modal fade" id="modalDetail" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-book me-2"></i>Detail Logbook</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="detailBody">
                <div class="text-center py-5"><i class="fas fa-spinner fa-spin fa-2x text-primary"></i></div>
            </div>
        </div>
    </div>
</div>

<script>
function bukaDetail(id) {
    document.getElementById('detailBody').innerHTML = '<div class="text-center py-5"><i class="fas fa-spinner fa-spin fa-2x text-primary"></i></div>';
    new bootstrap.Modal(document.getElementById('modalDetail')).show();
    fetch('detail_ajax.php?id=' + id)
        .then(r => r.text())
        .then(html => { document.getElementById('detailBody').innerHTML = html; });
}
// Refresh setelah validasi dari detail ajax
window.addEventListener('message', function(e) {
    if (e.data === 'refresh') { window.location.reload(); }
});
</script>

<?php include '../../includes/footer.php'; ?>





