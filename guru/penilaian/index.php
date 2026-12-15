<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';
checkRole('guru');

$guru_id = $_SESSION['guru_id'];

// Get students assigned to this guru
$stmt = $pdo->prepare("
    SELECT s.id as siswa_id, s.nis, s.nama_lengkap, j.kode_jurusan, t.nama_perusahaan, pen.nilai_akhir, pen.predikat, pen.id as nilai_id
    FROM siswa s
    JOIN penempatan_pkl p ON s.id = p.siswa_id
    JOIN kelompok_pkl k ON p.kelompok_id = k.id
    JOIN jurusan j ON s.jurusan_id = j.id
    JOIN tempat_pkl t ON k.tempat_id = t.id
    LEFT JOIN penilaian pen ON s.id = pen.siswa_id
    WHERE k.guru_id = ?
");
$stmt->execute([$guru_id]);
$students = $stmt->fetchAll();

include '../../includes/header.php';
?>

<div class="card shadow-sm mb-5 mb-xl-8">
    <div class="card-header border-0 pt-5">
        <h3 class="card-title align-items-start flex-column">
            <span class="card-label fw-bolder fs-3 mb-1">Penilaian PKL Siswa</span>
            <span class="text-muted mt-1 fw-bold fs-7">Input dan kelola nilai akhir PKL siswa bimbingan</span>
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
                        <th>Nilai Akhir</th>
                        <th>Predikat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($students) > 0): ?>
                        <?php foreach($students as $k => $st): ?>
                            <tr>
                                <td><?= $k + 1 ?></td>
                                <td><?= htmlspecialchars($st['nis']) ?></td>
                                <td><?= htmlspecialchars($st['nama_lengkap']) ?></td>
                                <td><?= htmlspecialchars($st['kode_jurusan']) ?></td>
                                <td><?= htmlspecialchars($st['nama_perusahaan']) ?></td>
                                <td><?= $st['nilai_akhir'] ? number_format($st['nilai_akhir'], 2) : '-' ?></td>
                                <td>
                                    <?php if($st['predikat']): ?>
                                        <span class="badge bg-success"><?= $st['predikat'] ?></span>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($st['nilai_id']): ?>
                                        <a href="edit.php?id=<?= $st['nilai_id'] ?>" class="btn btn-sm btn-info text-white">Lihat/Edit Nilai</a>
                                    <?php else: ?>
                                        <a href="create.php?siswa_id=<?= $st['siswa_id'] ?>" class="btn btn-sm btn-primary">Beri Nilai</a>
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




