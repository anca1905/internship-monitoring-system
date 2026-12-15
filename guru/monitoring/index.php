<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';
checkRole('guru');

$guru_id = $_SESSION['guru_id'];

// Get students assigned to this guru
$stmt = $pdo->prepare("
    SELECT s.id, s.nis, s.nama_lengkap, j.kode_jurusan, t.nama_perusahaan, k.status as status_kelompok,
        (SELECT COUNT(*) FROM logbook WHERE siswa_id = s.id) as total_logbook,
        (SELECT COUNT(*) FROM logbook WHERE siswa_id = s.id AND status = 'disetujui') as disetujui,
        (SELECT COUNT(*) FROM logbook WHERE siswa_id = s.id AND status = 'ditolak') as ditolak,
        (SELECT COUNT(*) FROM logbook WHERE siswa_id = s.id AND status = 'menunggu') as menunggu
    FROM siswa s
    JOIN penempatan_pkl p ON s.id = p.siswa_id
    JOIN kelompok_pkl k ON p.kelompok_id = k.id
    JOIN jurusan j ON s.jurusan_id = j.id
    JOIN tempat_pkl t ON k.tempat_id = t.id
    WHERE k.guru_id = ?
");
$stmt->execute([$guru_id]);
$students = $stmt->fetchAll();

// Asumsi jumlah hari PKL adalah 90 hari (3 bulan) untuk perhitungan progress bar
$target_logbook = 90; 

include '../../includes/header.php';
?>

<div class="card shadow-sm mb-5 mb-xl-8">
    <div class="card-header border-0 pt-5">
        <h3 class="card-title align-items-start flex-column">
            <span class="card-label fw-bolder fs-3 mb-1">Monitoring Progress Siswa</span>
            <span class="text-muted mt-1 fw-bold fs-7">Pantau persentase pengisian logbook siswa bimbingan</span>
        </h3>
    </div>
    <div class="card-body py-3">
        <div class="table-responsive">
            <table class="table align-middle table-row-dashed fs-6 gy-5 init-datatable">
                <thead>
                            <tr class="text-start text-gray-800 fw-bolder fs-7 text-uppercase gs-0">
                        <th>No</th>
                        <th>NIS</th>
                        <th>Nama Siswa</th>
                        <th>Jurusan</th>
                        <th>Tempat PKL</th>
                        <th>Logbook</th>
                        <th>Progress</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($students) > 0): ?>
                        <?php foreach($students as $k => $st): ?>
                            <?php 
                                $progress = ($st['disetujui'] / $target_logbook) * 100;
                                if($progress > 100) $progress = 100;
                            ?>
                            <tr>
                                <td><?= $k + 1 ?></td>
                                <td><?= htmlspecialchars($st['nis']) ?></td>
                                <td><?= htmlspecialchars($st['nama_lengkap']) ?></td>
                                <td><?= htmlspecialchars($st['kode_jurusan']) ?></td>
                                <td><?= htmlspecialchars($st['nama_perusahaan']) ?></td>
                                <td>
                                    <span class="badge bg-secondary" title="Total"><?= $st['total_logbook'] ?></span>
                                    <span class="badge bg-success" title="Disetujui"><?= $st['disetujui'] ?></span>
                                    <span class="badge bg-warning" title="Menunggu"><?= $st['menunggu'] ?></span>
                                    <span class="badge bg-danger" title="Ditolak"><?= $st['ditolak'] ?></span>
                                </td>
                                <td>
                                    <div class="progress" style="height: 15px; border-radius: 3px;" title="<?= round($progress) ?>%">
                                        <div class="progress-bar bg-success" role="progressbar" style="width: <?= $progress ?>%;" aria-valuenow="<?= $progress ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <small><?= round($progress) ?>% (<?= $st['disetujui'] ?>/<?= $target_logbook ?>)</small>
                                </td>
                                <td>
                                    <?php if($st['status_kelompok'] == 'aktif'): ?>
                                        <span class="badge bg-primary">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Selesai</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="8" class="text-center">Tidak ada siswa bimbingan.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>




