<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';
checkRole('siswa');

$siswa_id = $_SESSION['siswa_id'];

// Handle POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'tambah') {
        $tanggal    = $_POST['tanggal'] ?? '';
        $jam_mulai  = $_POST['jam_mulai'] ?? '';
        $jam_selesai= $_POST['jam_selesai'] ?? '';
        $kegiatan   = trim($_POST['kegiatan'] ?? '');
        $hasil      = trim($_POST['hasil'] ?? '');
        $kendala    = trim($_POST['kendala'] ?? '');
        $solusi     = trim($_POST['solusi'] ?? '');
        $dokumentasi = '';

        if ($tanggal && $jam_mulai && $jam_selesai && $kegiatan && $hasil) {
            // Upload foto
            if (!empty($_FILES['foto']['name'])) {
                $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg','jpeg','png']) && $_FILES['foto']['size'] <= 2097152) {
                    $newname = uniqid() . '_' . $siswa_id . '.' . $ext;
                    $dest = '../../uploads/logbook/' . $newname;
                    if (!is_dir('../../uploads/logbook/')) mkdir('../../uploads/logbook/', 0755, true);
                    if (move_uploaded_file($_FILES['foto']['tmp_name'], $dest)) $dokumentasi = $newname;
                } else {
                    header('Location: index.php?error=' . urlencode('Format foto tidak valid atau ukuran melebihi 2MB.'));
                    exit;
                }
            }

            $stmt = $pdo->prepare("INSERT INTO logbook (siswa_id, tanggal, jam_mulai, jam_selesai, kegiatan, hasil, kendala, solusi, dokumentasi) VALUES (?,?,?,?,?,?,?,?,?)");
            $stmt->execute([$siswa_id, $tanggal, $jam_mulai, $jam_selesai, $kegiatan, $hasil, $kendala, $solusi, $dokumentasi]);
            header('Location: index.php?success=' . urlencode('Logbook berhasil disimpan.'));
        } else {
            header('Location: index.php?error=' . urlencode('Semua kolom wajib diisi.'));
        }
        exit;
    }

    if ($action === 'edit') {
        $id       = (int)$_POST['id'];
        $tanggal  = $_POST['tanggal'] ?? '';
        $jam_mulai= $_POST['jam_mulai'] ?? '';
        $jam_selesai = $_POST['jam_selesai'] ?? '';
        $kegiatan = trim($_POST['kegiatan'] ?? '');
        $hasil    = trim($_POST['hasil'] ?? '');
        $kendala  = trim($_POST['kendala'] ?? '');
        $solusi   = trim($_POST['solusi'] ?? '');

        // Verifikasi ownership & status masih menunggu
        $cek = $pdo->prepare("SELECT id, dokumentasi FROM logbook WHERE id=? AND siswa_id=? AND status='menunggu'");
        $cek->execute([$id, $siswa_id]);
        $row = $cek->fetch();

        if (!$row) {
            header('Location: index.php?error=' . urlencode('Logbook tidak dapat diedit.'));
            exit;
        }

        $dokumentasi = $row['dokumentasi'];
        if (!empty($_FILES['foto']['name'])) {
            $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg','jpeg','png']) && $_FILES['foto']['size'] <= 2097152) {
                $newname = uniqid() . '_' . $siswa_id . '.' . $ext;
                $dest = '../../uploads/logbook/' . $newname;
                if (!is_dir('../../uploads/logbook/')) mkdir('../../uploads/logbook/', 0755, true);
                if (move_uploaded_file($_FILES['foto']['tmp_name'], $dest)) {
                    // Hapus file lama
                    if ($dokumentasi && file_exists('../../uploads/logbook/' . $dokumentasi)) unlink('../../uploads/logbook/' . $dokumentasi);
                    $dokumentasi = $newname;
                }
            }
        }

        $upd = $pdo->prepare("UPDATE logbook SET tanggal=?, jam_mulai=?, jam_selesai=?, kegiatan=?, hasil=?, kendala=?, solusi=?, dokumentasi=? WHERE id=? AND siswa_id=?");
        $upd->execute([$tanggal, $jam_mulai, $jam_selesai, $kegiatan, $hasil, $kendala, $solusi, $dokumentasi, $id, $siswa_id]);
        header('Location: index.php?success=' . urlencode('Logbook berhasil diperbarui.'));
        exit;
    }
}

// Filter
$status_filter = $_GET['status'] ?? 'semua';
$valid = ['semua','menunggu','disetujui','ditolak'];
if (!in_array($status_filter, $valid)) $status_filter = 'semua';

$sql = "SELECT * FROM logbook WHERE siswa_id = ?";
$params = [$siswa_id];
if ($status_filter !== 'semua') { $sql .= " AND status = ?"; $params[] = $status_filter; }
$sql .= " ORDER BY tanggal DESC";

$stmtList = $pdo->prepare($sql);
$stmtList->execute($params);
$logbooks = $stmtList->fetchAll();

// Counts
$countStmt = $pdo->prepare("SELECT SUM(1) AS total, SUM(status='menunggu') AS menunggu, SUM(status='disetujui') AS disetujui, SUM(status='ditolak') AS ditolak FROM logbook WHERE siswa_id=?");
$countStmt->execute([$siswa_id]);
$counts = $countStmt->fetch();

include '../../includes/header.php';
?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= $base_url ?>/siswa/dashboard.php">Dashboard</a></li>
        <li class="breadcrumb-item active">Logbook Harian</li>
    </ol>
</nav>

<div class="card shadow-sm mb-5 mb-xl-8">
    <div class="card-header border-0 pt-5 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <h3 class="card-title fw-bolder fs-3 text-dark mb-0"><i class="fas fa-book me-2 text-primary"></i>Logbook Harian PKL</h3>
        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="fas fa-plus me-1"></i>Isi Logbook Baru
        </button>
    </div>
    <div class="card-body border-bottom py-3">
        <div class="d-flex gap-2 flex-wrap">
            <a href="?status=semua"    class="btn btn-sm <?= $status_filter=='semua'    ?'btn-secondary':'btn-outline-secondary' ?>">Semua <span class="badge bg-light text-dark ms-1"><?= $counts['total'] ?? 0 ?></span></a>
            <a href="?status=menunggu" class="btn btn-sm <?= $status_filter=='menunggu' ?'btn-warning':'btn-outline-warning' ?>">Menunggu <span class="badge bg-light text-dark ms-1"><?= $counts['menunggu'] ?? 0 ?></span></a>
            <a href="?status=disetujui" class="btn btn-sm <?= $status_filter=='disetujui' ?'btn-success':'btn-outline-success' ?>">Disetujui <span class="badge bg-light text-dark ms-1"><?= $counts['disetujui'] ?? 0 ?></span></a>
            <a href="?status=ditolak"  class="btn btn-sm <?= $status_filter=='ditolak'  ?'btn-danger':'btn-outline-danger' ?>">Ditolak <span class="badge bg-light text-dark ms-1"><?= $counts['ditolak'] ?? 0 ?></span></a>
        </div>
    </div>
    <div class="card-body py-3">
        <div class="table-responsive">
            <table class="table align-middle table-row-dashed fs-6 gy-5 init-datatable">
            <thead>
                            <tr class="text-start text-gray-800 fw-bolder fs-7 text-uppercase gs-0">
                    <th>No</th>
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
                        <tr class="<?= $lb['status']==='ditolak' ? 'table-danger' : '' ?>">
                            <td><?= $k + 1 ?></td>
                            <td><?= date('d/m/Y', strtotime($lb['tanggal'])) ?></td>
                            <td><?= date('H:i', strtotime($lb['jam_mulai'])) ?>–<?= date('H:i', strtotime($lb['jam_selesai'])) ?></td>
                            <td><?= htmlspecialchars(mb_substr($lb['kegiatan'], 0, 55)) ?>...</td>
                            <td>
                                <?php if ($lb['status'] === 'menunggu'): ?>
                                    <span class="badge bg-warning text-dark">Menunggu</span>
                                <?php elseif ($lb['status'] === 'disetujui'): ?>
                                    <span class="badge bg-success">Disetujui</span>
                                <?php else: ?>
                                    <span class="badge bg-danger" title="<?= htmlspecialchars($lb['catatan_guru'] ?? '') ?>">Ditolak</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-info text-white" onclick="lihatDetail(<?= htmlspecialchars(json_encode($lb)) ?>)">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <?php if ($lb['status'] === 'menunggu'): ?>
                                    <button class="btn btn-sm btn-warning" onclick="editLogbook(<?= htmlspecialchars(json_encode($lb)) ?>)">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada logbook.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Logbook -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-plus me-2"></i>Isi Logbook Harian</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="post" enctype="multipart/form-data">
                <input type="hidden" name="action" value="tambah">
                <div class="modal-body">
                    <div class="row g-2">
                        <div class="col-md-4">
                            <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal" class="form-control form-control-sm" required max="<?= date('Y-m-d') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Jam Mulai <span class="text-danger">*</span></label>
                            <input type="time" name="jam_mulai" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Jam Selesai <span class="text-danger">*</span></label>
                            <input type="time" name="jam_selesai" class="form-control form-control-sm" required>
                        </div>
                    </div>
                    <div class="mt-2">
                        <label class="form-label">Kegiatan yang Dilakukan <span class="text-danger">*</span></label>
                        <textarea name="kegiatan" class="form-control form-control-sm" rows="3" required placeholder="Deskripsikan kegiatan yang Anda lakukan hari ini..."></textarea>
                    </div>
                    <div class="mt-2">
                        <label class="form-label">Hasil Kegiatan <span class="text-danger">*</span></label>
                        <textarea name="hasil" class="form-control form-control-sm" rows="2" required placeholder="Apa hasil yang dicapai dari kegiatan tersebut?"></textarea>
                    </div>
                    <div class="row g-2 mt-1">
                        <div class="col-md-6">
                            <label class="form-label">Kendala <small class="text-muted">(opsional)</small></label>
                            <textarea name="kendala" class="form-control form-control-sm" rows="2" placeholder="Kendala yang dihadapi..."></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Solusi <small class="text-muted">(opsional)</small></label>
                            <textarea name="solusi" class="form-control form-control-sm" rows="2" placeholder="Solusi yang dilakukan..."></textarea>
                        </div>
                    </div>
                    <div class="mt-2">
                        <label class="form-label">Foto Dokumentasi <small class="text-muted">(JPG/PNG, maks 2MB)</small></label>
                        <input type="file" name="foto" class="form-control form-control-sm" accept="image/jpeg,image/png">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-save me-1"></i>Simpan Logbook</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Logbook -->
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Logbook</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="post" enctype="multipart/form-data">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="edit_id">
                <div class="modal-body">
                    <div class="row g-2">
                        <div class="col-md-4">
                            <label class="form-label">Tanggal</label>
                            <input type="date" name="tanggal" id="edit_tanggal" class="form-control form-control-sm" required max="<?= date('Y-m-d') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Jam Mulai</label>
                            <input type="time" name="jam_mulai" id="edit_jam_mulai" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Jam Selesai</label>
                            <input type="time" name="jam_selesai" id="edit_jam_selesai" class="form-control form-control-sm" required>
                        </div>
                    </div>
                    <div class="mt-2">
                        <label class="form-label">Kegiatan</label>
                        <textarea name="kegiatan" id="edit_kegiatan" class="form-control form-control-sm" rows="3" required></textarea>
                    </div>
                    <div class="mt-2">
                        <label class="form-label">Hasil Kegiatan</label>
                        <textarea name="hasil" id="edit_hasil" class="form-control form-control-sm" rows="2" required></textarea>
                    </div>
                    <div class="row g-2 mt-1">
                        <div class="col-md-6">
                            <label class="form-label">Kendala</label>
                            <textarea name="kendala" id="edit_kendala" class="form-control form-control-sm" rows="2"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Solusi</label>
                            <textarea name="solusi" id="edit_solusi" class="form-control form-control-sm" rows="2"></textarea>
                        </div>
                    </div>
                    <div class="mt-2">
                        <label class="form-label">Ganti Foto <small class="text-muted">(kosongkan jika tidak ingin mengganti)</small></label>
                        <input type="file" name="foto" class="form-control form-control-sm" accept="image/jpeg,image/png">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-save me-1"></i>Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Detail Logbook -->
<div class="modal fade" id="modalDetail" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-eye me-2"></i>Detail Logbook</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="detailContent"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
function lihatDetail(lb) {
    const badges = {menunggu:'<span class="badge bg-warning text-dark">Menunggu Validasi</span>',disetujui:'<span class="badge bg-success">Disetujui</span>',ditolak:'<span class="badge bg-danger">Ditolak</span>'};
    let catatanHtml = '';
    if (lb.status === 'ditolak' && lb.catatan_guru) {
        catatanHtml = `<div class="alert alert-danger mt-2"><strong>Catatan Guru:</strong> ${lb.catatan_guru}</div>`;
    } else if (lb.status === 'disetujui' && lb.catatan_guru) {
        catatanHtml = `<div class="alert alert-success mt-2"><strong>Catatan Guru:</strong> ${lb.catatan_guru}</div>`;
    }
    let fotoHtml = lb.dokumentasi ? `<tr><th>Foto</th><td><img src="<?= $base_url ?>/uploads/logbook/${lb.dokumentasi}" class="img-fluid rounded" style="max-height:250px;"></td></tr>` : '';
    document.getElementById('detailContent').innerHTML = `
        ${catatanHtml}
        <table class="table table-bordered table-sm">
            <tr><th width="160">Tanggal</th><td>${new Date(lb.tanggal).toLocaleDateString('id-ID',{day:'2-digit',month:'long',year:'numeric'})}</td></tr>
            <tr><th>Waktu</th><td>${lb.jam_mulai} – ${lb.jam_selesai}</td></tr>
            <tr><th>Kegiatan</th><td style="white-space:pre-wrap">${lb.kegiatan}</td></tr>
            <tr><th>Hasil</th><td style="white-space:pre-wrap">${lb.hasil}</td></tr>
            <tr><th>Kendala</th><td style="white-space:pre-wrap">${lb.kendala || '-'}</td></tr>
            <tr><th>Solusi</th><td style="white-space:pre-wrap">${lb.solusi || '-'}</td></tr>
            <tr><th>Status</th><td>${badges[lb.status]}</td></tr>
            ${fotoHtml}
        </table>`;
    new bootstrap.Modal(document.getElementById('modalDetail')).show();
}

function editLogbook(lb) {
    document.getElementById('edit_id').value       = lb.id;
    document.getElementById('edit_tanggal').value  = lb.tanggal;
    document.getElementById('edit_jam_mulai').value= lb.jam_mulai;
    document.getElementById('edit_jam_selesai').value = lb.jam_selesai;
    document.getElementById('edit_kegiatan').value = lb.kegiatan;
    document.getElementById('edit_hasil').value    = lb.hasil;
    document.getElementById('edit_kendala').value  = lb.kendala || '';
    document.getElementById('edit_solusi').value   = lb.solusi  || '';
    new bootstrap.Modal(document.getElementById('modalEdit')).show();
}
</script>

<?php include '../../includes/footer.php'; ?>





