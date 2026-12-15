<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';
checkRole('guru');
$guru_id = $_SESSION['guru_id'];

$stmt = $pdo->prepare("
    SELECT s.id, s.nis, s.nama_lengkap, j.kode_jurusan, j.nama_jurusan, kls.nama_kelas,
        t.nama_perusahaan, k.kode_kelompok, k.status,
        (SELECT COUNT(*) FROM logbook WHERE siswa_id=s.id) as total_logbook,
        (SELECT COUNT(*) FROM logbook WHERE siswa_id=s.id AND status='disetujui') as disetujui,
        (SELECT COUNT(*) FROM absensi WHERE siswa_id=s.id) as total_absensi
    FROM siswa s
    JOIN jurusan j ON s.jurusan_id = j.id
    JOIN kelas kls ON s.kelas_id = kls.id
    JOIN penempatan_pkl p ON s.id = p.siswa_id
    JOIN kelompok_pkl k ON p.kelompok_id = k.id
    JOIN tempat_pkl t ON k.tempat_id = t.id
    WHERE k.guru_id = ?
");
$stmt->execute([$guru_id]);
$siswa_list = $stmt->fetchAll();

include '../../includes/header.php';
?>

<div class="card mb-5 mb-xl-8">
    <div class="card-header border-0 pt-5">
        <h3 class="card-title align-items-start flex-column">
            <span class="card-label fw-bolder fs-3 mb-1">Daftar Siswa Bimbingan</span>
            <span class="text-muted mt-1 fw-bold fs-7">Siswa yang dibimbing dalam kelompok PKL aktif</span>
        </h3>
    </div>
    <div class="card-body py-3">
        <div class="table-responsive">
            <table class="table align-middle table-row-dashed fs-6 gy-5 init-datatable">
                <thead>
                    <tr class="text-start text-gray-800 fw-bolder fs-7 text-uppercase gs-0">
                        <th>No</th>
                        <th>NIS</th>
                        <th>Nama</th>
                        <th>Jurusan</th>
                        <th>Kelas</th>
                        <th>Tempat PKL</th>
                        <th>Kelompok</th>
                        <th>Logbook</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($siswa_list)): ?>
                        <?php foreach ($siswa_list as $index => $s): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars($s['nis']) ?></td>
                            <td><span class="fw-bolder text-dark"><?= htmlspecialchars($s['nama_lengkap']) ?></span></td>
                            <td><?= htmlspecialchars($s['kode_jurusan']) ?></td>
                            <td><?= htmlspecialchars($s['nama_kelas']) ?></td>
                            <td><?= htmlspecialchars($s['nama_perusahaan']) ?></td>
                            <td><span class="badge badge-light-primary"><?= htmlspecialchars($s['kode_kelompok']) ?></span></td>
                            <td><?= $s['disetujui'] ?> / <?= $s['total_logbook'] ?></td>
                            <td>
                                <?php if ($s['status'] == 'aktif'): ?>
                                    <span class="badge badge-light-success">Aktif</span>
                                <?php else: ?>
                                    <span class="badge badge-light-secondary"><?= htmlspecialchars(ucfirst($s['status'])) ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <button type="button" class="btn btn-icon btn-light-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalDetail<?= $s['id'] ?>">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Detail (Placed outside table) -->
<?php foreach ($siswa_list as $s): ?>
<div class="modal fade" id="modalDetail<?= $s['id'] ?>" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bolder">Detail Siswa: <?= htmlspecialchars($s['nama_lengkap']) ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <table class="table table-sm table-borderless">
                    <tr><th width="40%" class="fw-bold text-gray-600">NIS</th><td>: <?= htmlspecialchars($s['nis']) ?></td></tr>
                    <tr><th class="fw-bold text-gray-600">Nama Lengkap</th><td>: <?= htmlspecialchars($s['nama_lengkap']) ?></td></tr>
                    <tr><th class="fw-bold text-gray-600">Jurusan</th><td>: <?= htmlspecialchars($s['nama_jurusan']) ?></td></tr>
                    <tr><th class="fw-bold text-gray-600">Kelas</th><td>: <?= htmlspecialchars($s['nama_kelas']) ?></td></tr>
                    <tr><th class="fw-bold text-gray-600">Tempat PKL</th><td>: <?= htmlspecialchars($s['nama_perusahaan']) ?></td></tr>
                    <tr><th class="fw-bold text-gray-600">Kode Kelompok</th><td>: <?= htmlspecialchars($s['kode_kelompok']) ?></td></tr>
                    <tr><th class="fw-bold text-gray-600">Status Kelompok</th><td>: <?= htmlspecialchars(ucfirst($s['status'])) ?></td></tr>
                    <tr><th class="fw-bold text-gray-600">Total Logbook</th><td>: <?= $s['total_logbook'] ?></td></tr>
                    <tr><th class="fw-bold text-gray-600">Logbook Disetujui</th><td>: <?= $s['disetujui'] ?></td></tr>
                    <tr><th class="fw-bold text-gray-600">Total Absensi</th><td>: <?= $s['total_absensi'] ?></td></tr>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>

<?php include '../../includes/footer.php'; ?>

