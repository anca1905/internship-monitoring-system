<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';
checkRole('siswa');

$siswa_id = $_SESSION['siswa_id'];

// Get Data Siswa & PKL
$stmtInfo = $pdo->prepare("
    SELECT s.nis, s.nama_lengkap, j.nama_jurusan, kls.nama_kelas,
           t.nama_perusahaan, t.alamat, t.pembimbing_lapangan,
           g.nama_guru, p.tanggal_mulai, p.tanggal_selesai
    FROM siswa s
    JOIN jurusan j ON s.jurusan_id = j.id
    JOIN kelas kls ON s.kelas_id = kls.id
    LEFT JOIN penempatan_pkl pen ON s.id = pen.siswa_id
    LEFT JOIN kelompok_pkl k ON pen.kelompok_id = k.id
    LEFT JOIN tempat_pkl t ON k.tempat_id = t.id
    LEFT JOIN guru g ON k.guru_id = g.id
    LEFT JOIN periode_pkl p ON k.periode_id = p.id
    WHERE s.id = ?
");
$stmtInfo->execute([$siswa_id]);
$info = $stmtInfo->fetch();

// Rekap Logbook
$stmtLog = $pdo->prepare("
    SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN status = 'disetujui' THEN 1 ELSE 0 END) as disetujui,
        SUM(CASE WHEN status = 'ditolak' THEN 1 ELSE 0 END) as ditolak,
        SUM(CASE WHEN status = 'menunggu' THEN 1 ELSE 0 END) as menunggu
    FROM logbook WHERE siswa_id = ?
");
$stmtLog->execute([$siswa_id]);
$log = $stmtLog->fetch();

// Rekap Absensi
$stmtAbs = $pdo->prepare("
    SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN status = 'hadir' THEN 1 ELSE 0 END) as hadir,
        SUM(CASE WHEN status = 'izin' THEN 1 ELSE 0 END) as izin,
        SUM(CASE WHEN status = 'sakit' THEN 1 ELSE 0 END) as sakit,
        SUM(CASE WHEN status = 'alpa' THEN 1 ELSE 0 END) as alpa
    FROM absensi WHERE siswa_id = ?
");
$stmtAbs->execute([$siswa_id]);
$abs = $stmtAbs->fetch();

// Penilaian
$stmtNilai = $pdo->prepare("SELECT * FROM penilaian WHERE siswa_id = ?");
$stmtNilai->execute([$siswa_id]);
$nilai = $stmtNilai->fetch();

include '../../includes/header.php';
?>

<div class="card mb-3 no-print">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title">Ringkasan PKL</h3>
        <button type="button" class="btn btn-success" onclick="window.print()"><i class="fas fa-print"></i> Cetak Laporan</button>
    </div>
</div>

<div class="card printable">
    <div class="card-header bg-white text-center">
        <h4 class="mb-0 mt-3">LEMBAR PENILAIAN & RINGKASAN PRAKTIK KERJA LAPANGAN</h4>
        <h5 class="mb-0">SMK PELAYARAN NIAGA BOMBANA</h5>
        <hr style="border-top: 2px solid #333;">
    </div>
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-6">
                <table class="table table-sm">
                    <tr><td width="150">Nama Siswa</td><td>: <?= htmlspecialchars($info['nama_lengkap']) ?></td></tr>
                    <tr><td>NIS</td><td>: <?= htmlspecialchars($info['nis']) ?></td></tr>
                    <tr><td>Jurusan</td><td>: <?= htmlspecialchars($info['nama_jurusan']) ?></td></tr>
                    <tr><td>Kelas</td><td>: <?= htmlspecialchars($info['nama_kelas']) ?></td></tr>
                </table>
            </div>
            <div class="col-6">
                <table class="table table-sm">
                    <tr><td width="150">Tempat PKL</td><td>: <?= htmlspecialchars($info['nama_perusahaan'] ?? '-') ?></td></tr>
                    <tr><td>Pembimbing Lpg.</td><td>: <?= htmlspecialchars($info['pembimbing_lapangan'] ?? '-') ?></td></tr>
                    <tr><td>Guru Pembimbing</td><td>: <?= htmlspecialchars($info['nama_guru'] ?? '-') ?></td></tr>
                    <tr><td>Waktu PKL</td><td>: <?= $info['tanggal_mulai'] ? date('d/m/Y', strtotime($info['tanggal_mulai'])) . ' s.d ' . date('d/m/Y', strtotime($info['tanggal_selesai'])) : '-' ?></td></tr>
                </table>
            </div>
        </div>
        
        <h5 class="mt-4 border-bottom pb-2">Rekapitulasi Kehadiran & Kegiatan</h5>
        <div class="row mb-4">
            <div class="col-md-6">
                <table class="table table-sm">
                    <tr class="table-light"><th colspan="2" class="text-center">Logbook Harian</th></tr>
                    <tr><td>Total Logbook</td><td class="text-center"><?= $log['total'] ?></td></tr>
                    <tr><td>Logbook Disetujui</td><td class="text-center"><?= $log['disetujui'] ?></td></tr>
                    <tr><td>Logbook Ditolak</td><td class="text-center"><?= $log['ditolak'] ?></td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-sm">
                    <tr class="table-light"><th colspan="2" class="text-center">Absensi</th></tr>
                    <tr><td>Hadir</td><td class="text-center"><?= $abs['hadir'] ?></td></tr>
                    <tr><td>Izin / Sakit</td><td class="text-center"><?= $abs['izin'] ?> / <?= $abs['sakit'] ?></td></tr>
                    <tr><td>Tanpa Keterangan</td><td class="text-center"><?= $abs['alpa'] ?></td></tr>
                </table>
            </div>
        </div>

        <h5 class="mt-4 border-bottom pb-2">Hasil Penilaian</h5>
        <?php if($nilai): ?>
            <table class="table table-sm">
                <tr><td>Kedisiplinan</td><td class="text-center"><?= $nilai['kedisiplinan'] ?></td></tr>
                <tr><td>Tanggung Jawab</td><td class="text-center"><?= $nilai['tanggung_jawab'] ?></td></tr>
                <tr><td>Kerja Sama</td><td class="text-center"><?= $nilai['kerja_sama'] ?></td></tr>
                <tr><td>Keterampilan</td><td class="text-center"><?= $nilai['keterampilan'] ?></td></tr>
                <tr><td>Sikap / Etika</td><td class="text-center"><?= $nilai['sikap'] ?></td></tr>
                <tr><td>Kehadiran</td><td class="text-center"><?= $nilai['kehadiran'] ?></td></tr>
                <tr class="table-light fw-bold"><td>NILAI AKHIR</td><td class="text-center"><?= number_format($nilai['nilai_akhir'], 2) ?></td></tr>
                <tr class="table-light fw-bold"><td>PREDIKAT</td><td class="text-center fs-5 text-success"><?= $nilai['predikat'] ?></td></tr>
            </table>
            <?php if($nilai['catatan']): ?>
                <div class="alert alert-info mt-3">
                    <strong>Catatan Guru Pembimbing:</strong><br>
                    <?= nl2br(htmlspecialchars($nilai['catatan'])) ?>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="alert alert-warning">Belum ada penilaian dari Guru Pembimbing.</div>
        <?php endif; ?>
        
        <div class="mt-5 pt-5 row text-center">
            <div class="col-6"></div>
            <div class="col-6">
                <p>Bombana, <?= date('d M Y') ?><br>Guru Pembimbing,</p>
                <br><br><br>
                <p class="fw-bold mb-0"><u><?= htmlspecialchars($info['nama_guru'] ?? '...........................') ?></u></p>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>


