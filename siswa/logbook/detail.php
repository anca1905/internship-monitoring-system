<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';
checkRole('siswa');

$id = $_GET['id'] ?? 0;
$siswa_id = $_SESSION['siswa_id'];

$stmt = $pdo->prepare("SELECT * FROM logbook WHERE id = ? AND siswa_id = ?");
$stmt->execute([$id, $siswa_id]);
$logbook = $stmt->fetch();

if (!$logbook) {
    die("Data tidak ditemukan.");
}

include '../../includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Detail Logbook</h3>
    </div>
    <div class="card-body">
        <?php if($logbook['status'] == 'ditolak'): ?>
            <div class="alert alert-danger">
                <strong>Logbook Ditolak!</strong><br>
                Catatan Guru: <?= nl2br(htmlspecialchars($logbook['catatan_guru'])) ?>
            </div>
        <?php elseif($logbook['status'] == 'disetujui'): ?>
            <div class="alert alert-success">
                <strong>Logbook Disetujui!</strong>
                <?php if($logbook['catatan_guru']): ?>
                    <br>Catatan Guru: <?= nl2br(htmlspecialchars($logbook['catatan_guru'])) ?>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <table class="table table-bordered">
            <tr><th width="200">Tanggal</th><td><?= date('d/m/Y', strtotime($logbook['tanggal'])) ?></td></tr>
            <tr><th>Waktu</th><td><?= date('H:i', strtotime($logbook['jam_mulai'])) ?> - <?= date('H:i', strtotime($logbook['jam_selesai'])) ?></td></tr>
            <tr><th>Kegiatan</th><td><?= nl2br(htmlspecialchars($logbook['kegiatan'])) ?></td></tr>
            <tr><th>Hasil</th><td><?= nl2br(htmlspecialchars($logbook['hasil'])) ?></td></tr>
            <tr><th>Kendala</th><td><?= nl2br(htmlspecialchars($logbook['kendala'])) ?></td></tr>
            <tr><th>Solusi</th><td><?= nl2br(htmlspecialchars($logbook['solusi'])) ?></td></tr>
            <tr><th>Status Saat Ini</th>
                <td>
                    <?php if($logbook['status'] == 'menunggu'): ?>
                        <span class="badge bg-warning">Menunggu</span>
                    <?php elseif($logbook['status'] == 'disetujui'): ?>
                        <span class="badge bg-success">Disetujui</span>
                    <?php else: ?>
                        <span class="badge bg-danger">Ditolak</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php if(!empty($logbook['dokumentasi'])): ?>
            <tr><th>Dokumentasi</th>
                <td>
                    <img src="../../uploads/logbook/<?= htmlspecialchars($logbook['dokumentasi']) ?>" alt="Dokumentasi" class="img-fluid rounded" style="max-height: 300px;">
                </td>
            </tr>
            <?php endif; ?>
        </table>
        
        <div class="mt-3">
            <a href="index.php" class="btn btn-secondary">Kembali</a>
            <?php if($logbook['status'] == 'menunggu'): ?>
                <a href="edit.php?id=<?= $logbook['id'] ?>" class="btn btn-warning">Edit Logbook</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>


