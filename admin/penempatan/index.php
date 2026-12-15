<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';
checkRole('admin');


$conn = $pdo;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];
        
        if ($action === 'tambah') {
            $kelompok_id = $_POST['kelompok_id'];
            $siswa_ids = isset($_POST['siswa_id']) ? $_POST['siswa_id'] : [];
            
            try {
                $conn->beginTransaction();
                $stmt = $conn->prepare("INSERT INTO penempatan_pkl (kelompok_id, siswa_id) VALUES (?, ?)");
                foreach ($siswa_ids as $siswa_id) {
                    $stmt->execute([$kelompok_id, $siswa_id]);
                }
                $conn->commit();
                header("Location: index.php?success=1");
                exit();
            } catch (PDOException $e) {
                $conn->rollBack();
                header("Location: index.php?error=1");
                exit();
            }
        }
    }
}

if (isset($_GET['action']) && $_GET['action'] === 'hapus') {
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $stmt = $conn->prepare("DELETE FROM penempatan_pkl WHERE id=?");
        if ($stmt->execute([$id])) {
            header("Location: index.php?success=1");
            exit();
        } else {
            header("Location: index.php?error=1");
            exit();
        }
    }
}

$search_kelompok = isset($_GET['kelompok_id']) ? $_GET['kelompok_id'] : '';

$query = "SELECT pen.*, k.kode_kelompok, s.nama_lengkap as nama_siswa, s.nis, t.nama_perusahaan, g.nama_guru as nama_guru, p.tahun_ajaran 
          FROM penempatan_pkl pen
          JOIN kelompok_pkl k ON pen.kelompok_id = k.id
          JOIN siswa s ON pen.siswa_id = s.id
          JOIN tempat_pkl t ON k.tempat_id = t.id
          JOIN guru g ON k.guru_id = g.id
          JOIN periode_pkl p ON k.periode_id = p.id";
$params = [];
if (!empty($search_kelompok)) {
    $query .= " WHERE k.id = ?";
    $params[] = $search_kelompok;
}
$query .= " ORDER BY k.kode_kelompok ASC, s.nama_lengkap ASC";
$stmt = $conn->prepare($query);
$stmt->execute($params);
$penempatans = $stmt->fetchAll(PDO::FETCH_ASSOC);

$query_k = "SELECT k.id, k.kode_kelompok, p.tahun_ajaran, t.nama_perusahaan 
            FROM kelompok_pkl k
            JOIN periode_pkl p ON k.periode_id = p.id
            JOIN tempat_pkl t ON k.tempat_id = t.id
            WHERE k.status = 'Aktif'
            ORDER BY k.kode_kelompok ASC";
$kelompoks_aktif = $conn->query($query_k)->fetchAll(PDO::FETCH_ASSOC);

$semua_kelompok = $conn->query("SELECT id, kode_kelompok FROM kelompok_pkl ORDER BY kode_kelompok ASC")->fetchAll(PDO::FETCH_ASSOC);

$query_s = "SELECT s.id, s.nis, s.nama_lengkap, kls.nama_kelas FROM siswa s JOIN kelas kls ON s.kelas_id = kls.id 
            WHERE s.id NOT IN (
                SELECT pen.siswa_id FROM penempatan_pkl pen 
                JOIN kelompok_pkl k ON pen.kelompok_id = k.id 
                WHERE k.status = 'Aktif'
            )
            ORDER BY kls.nama_kelas ASC, s.nama_lengkap ASC";
$siswas_tersedia = $conn->query($query_s)->fetchAll(PDO::FETCH_ASSOC);

include '../../includes/header.php';
?>

<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Penempatan PKL Siswa</h2>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="fas fa-plus-circle"></i> Tambah Penempatan
        </button>
    </div>

    <div class="card mb-4" style="border-radius: 3px;">
        <div class="card-body">
            <form method="GET" class="row g-3 mb-3">
                <div class="col-md-4">
                    <select name="kelompok_id" class="form-select">
                        <option value="">-- Semua Kelompok --</option>
                        <?php foreach ($semua_kelompok as $k): ?>
                            <option value="<?= $k['id'] ?>" <?= ($search_kelompok == $k['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($k['kode_kelompok']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-secondary">Filter</button>
                    <a href="index.php" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table align-middle table-row-dashed fs-6 gy-5 init-datatable">
                    <thead class="table-light">
                        <tr class="text-start text-gray-800 fw-bolder fs-7 text-uppercase gs-0">
                            <th>No</th>
                            <th>Kode Kelompok</th>
                            <th>Nama Siswa (NIS)</th>
                            <th>Tempat PKL</th>
                            <th>Guru Pembimbing</th>
                            <th>Periode</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($penempatans) > 0): ?>
                            <?php $no = 1; foreach ($penempatans as $row): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><span class="badge bg-info text-dark"><?= htmlspecialchars($row['kode_kelompok']) ?></span></td>
                                    <td><?= htmlspecialchars($row['nama_siswa']) ?> (<?= htmlspecialchars($row['nis']) ?>)</td>
                                    <td><?= htmlspecialchars($row['nama_perusahaan']) ?></td>
                                    <td><?= htmlspecialchars($row['nama_guru']) ?></td>
                                    <td><?= htmlspecialchars($row['tahun_ajaran']) ?></td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete('index.php?action=hapus&id=<?= $row['id'] ?>')">
                                            Hapus
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center">Tidak ada data penempatan ditemukan.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content" style="border-radius: 3px;">
            <div class="modal-header" style="background:#343a40; color:white;">
                <h5 class="modal-title">Tambah Penempatan PKL</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="post">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Pilih Kelompok (Aktif)</label>
                        <select name="kelompok_id" class="form-select" required>
                            <option value="">-- Pilih Kelompok --</option>
                            <?php foreach ($kelompoks_aktif as $k): ?>
                                <option value="<?= $k['id'] ?>">
                                    <?= htmlspecialchars($k['kode_kelompok']) ?> - <?= htmlspecialchars($k['nama_perusahaan']) ?> (Periode: <?= htmlspecialchars($k['tahun_ajaran']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pilih Siswa (Bisa lebih dari satu)</label>
                        <select name="siswa_id[]" class="form-select" multiple size="10" required>
                            <?php foreach ($siswas_tersedia as $s): ?>
                                <option value="<?= $s['id'] ?>">
                                    <?= htmlspecialchars($s['nama_kelas']) ?> - <?= htmlspecialchars($s['nama_lengkap']) ?> (<?= htmlspecialchars($s['nis']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-text">Tahan tombol Ctrl (Windows) atau Command (Mac) untuk memilih lebih dari satu siswa.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="action" value="tambah" class="btn btn-primary btn-sm">Simpan Penempatan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>

<script>
function confirmDelete(url) {
    Swal.fire({
        title: 'Hapus Penempatan?',
        text: 'Data yang dihapus tidak dapat dikembalikan!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = url;
        }
    });
}
</script>

<?php if (isset($_GET['success'])): ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil',
    text: 'Data berhasil disimpan.',
    showConfirmButton: false,
    timer: 1500
}).then(() => {
    window.history.replaceState(null, null, window.location.pathname);
});
</script>
<?php endif; ?>

<?php if (isset($_GET['error'])): ?>
<script>
Swal.fire({
    icon: 'error',
    title: 'Gagal',
    text: 'Terjadi kesalahan saat memproses data. Pastikan tidak ada duplikasi penempatan.',
    showConfirmButton: true
}).then(() => {
    window.history.replaceState(null, null, window.location.pathname);
});
</script>
<?php endif; ?>







