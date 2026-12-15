<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';
checkRole('admin');

$periode_id = (int)($_GET['periode_id'] ?? 0);
$jurusan_id = (int)($_GET['jurusan_id'] ?? 0);

$sql = "
    SELECT s.nis, s.nama_lengkap, j.nama_jurusan, kls.nama_kelas,
           t.nama_perusahaan, g.nama_guru,
           (SELECT COUNT(*) FROM logbook WHERE siswa_id=s.id) AS total_logbook,
           (SELECT COUNT(*) FROM logbook WHERE siswa_id=s.id AND status='disetujui') AS log_disetujui,
           (SELECT COUNT(*) FROM logbook WHERE siswa_id=s.id AND status='ditolak') AS log_ditolak,
           (SELECT COUNT(*) FROM absensi WHERE siswa_id=s.id AND status='hadir') AS total_hadir,
           (SELECT COUNT(*) FROM absensi WHERE siswa_id=s.id AND status='alpa') AS total_alpa,
           pen.nilai_akhir, pen.predikat, k.status AS status_kelompok, pp.tahun_ajaran
    FROM siswa s
    JOIN jurusan j ON s.jurusan_id = j.id
    JOIN kelas kls ON s.kelas_id = kls.id
    LEFT JOIN penempatan_pkl pm ON s.id = pm.siswa_id
    LEFT JOIN kelompok_pkl k ON pm.kelompok_id = k.id
    LEFT JOIN tempat_pkl t ON k.tempat_id = t.id
    LEFT JOIN guru g ON k.guru_id = g.id
    LEFT JOIN periode_pkl pp ON k.periode_id = pp.id
    LEFT JOIN penilaian pen ON s.id = pen.siswa_id
    WHERE 1=1
";
$params = [];
if ($periode_id) { $sql .= " AND k.periode_id = ?"; $params[] = $periode_id; }
if ($jurusan_id) { $sql .= " AND s.jurusan_id = ?"; $params[] = $jurusan_id; }
$sql .= " ORDER BY s.nama_lengkap ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$laporan = $stmt->fetchAll();

$periodes = $pdo->query("SELECT * FROM periode_pkl ORDER BY id DESC")->fetchAll();
$jurusans = $pdo->query("SELECT * FROM jurusan")->fetchAll();

include '../../includes/header.php';
?>

<nav aria-label="breadcrumb" class="no-print">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= $base_url ?>/admin/dashboard.php">Dashboard</a></li>
        <li class="breadcrumb-item active">Laporan PKL</li>
    </ol>
</nav>

<!-- Filter Card -->
<div class="card no-print">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-filter me-2"></i>Filter Laporan</h3></div>
    <div class="card-body">
        <form method="get" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Periode PKL</label>
                <select name="periode_id" class="form-select form-select-sm">
                    <option value="">Semua Periode</option>
                    <?php foreach ($periodes as $p): ?>
                        <option value="<?= $p['id'] ?>" <?= $periode_id == $p['id'] ? 'selected' : '' ?>><?= htmlspecialchars($p['tahun_ajaran']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Jurusan</label>
                <select name="jurusan_id" class="form-select form-select-sm">
                    <option value="">Semua Jurusan</option>
                    <?php foreach ($jurusans as $j): ?>
                        <option value="<?= $j['id'] ?>" <?= $jurusan_id == $j['id'] ? 'selected' : '' ?>><?= htmlspecialchars($j['nama_jurusan']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search me-1"></i>Tampilkan</button>
                <button type="button" class="btn btn-success btn-sm" onclick="window.print()"><i class="fas fa-print me-1"></i>Cetak Laporan</button>
            </div>
        </form>
    </div>
</div>

<!-- Laporan Table -->
<div class="card">
    <div class="card-header">
        <div class="text-center w-100">
            <h5 class="mb-0 fw-bold">LAPORAN MONITORING PRAKTIK KERJA LAPANGAN (PKL)</h5>
            <div>SMK PELAYARAN NIAGA BOMBANA</div>
            <small class="text-muted">Desa Batuputih, Kec. Poleang Selatan, Kab. Bombana, Sulawesi Tenggara</small>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table align-middle table-row-dashed fs-6 gy-5 init-datatable">
            <thead class="table-light">
                <tr class="text-start text-gray-800 fw-bolder fs-7 text-uppercase gs-0">
                    <th>No</th>
                    <th>NIS</th>
                    <th>Nama Siswa</th>
                    <th>Jurusan</th>
                    <th>Tempat PKL</th>
                    <th>Guru Pembimbing</th>
                    <th class="text-center">Log OK</th>
                    <th class="text-center">Hadir</th>
                    <th class="text-center">Alpa</th>
                    <th class="text-center">Nilai</th>
                    <th class="text-center">Predikat</th>
                    <th class="no-print">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($laporan) > 0): ?>
                    <?php foreach ($laporan as $k => $l): ?>
                        <tr>
                            <td><?= $k + 1 ?></td>
                            <td><?= htmlspecialchars($l['nis']) ?></td>
                            <td><?= htmlspecialchars($l['nama_lengkap']) ?></td>
                            <td><?= htmlspecialchars($l['nama_jurusan']) ?></td>
                            <td><?= htmlspecialchars($l['nama_perusahaan'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($l['nama_guru'] ?? '-') ?></td>
                            <td class="text-center"><?= $l['log_disetujui'] ?>/<?= $l['total_logbook'] ?></td>
                            <td class="text-center"><?= $l['total_hadir'] ?></td>
                            <td class="text-center"><?= $l['total_alpa'] ?></td>
                            <td class="text-center"><?= $l['nilai_akhir'] ? number_format($l['nilai_akhir'], 2) : '-' ?></td>
                            <td class="text-center">
                                <?php if ($l['predikat']): ?>
                                    <strong class="text-<?= $l['predikat']=='A'?'success':($l['predikat']=='B'?'primary':($l['predikat']=='C'?'warning':'danger')) ?>"><?= $l['predikat'] ?></strong>
                                <?php else: ?>-<?php endif; ?>
                            </td>
                            <td class="no-print">
                                <?php if ($l['status_kelompok'] === 'aktif'): ?>
                                    <span class="badge bg-primary">Aktif</span>
                                <?php elseif ($l['status_kelompok'] === 'selesai'): ?>
                                    <span class="badge bg-secondary">Selesai</span>
                                <?php else: ?>
                                    <span class="badge bg-light text-dark border">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="12" class="text-center text-muted py-4">Tidak ada data.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="card-body py-2 border-top d-flex justify-content-between small text-muted no-print">
        <span>Total: <strong><?= count($laporan) ?></strong> siswa</span>
        <span>Dicetak: <?= date('d/m/Y H:i') ?></span>
    </div>
</div>

<style>
@media print {
    .no-print { display: none !important; }
    body { font-size: 11px; }
    .card { border: 1px solid #aaa !important; }
    .card-header { border-bottom: 2px solid #333 !important; }
}
</style>

<?php include '../../includes/footer.php'; ?>

