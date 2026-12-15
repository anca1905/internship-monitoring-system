<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';
checkRole('siswa');
$siswa_id = $_SESSION['siswa_id'];
$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'edit_profil') {
        $alamat = htmlspecialchars($_POST['alamat'] ?? '');
        $no_hp = htmlspecialchars($_POST['no_hp'] ?? '');
        $email = htmlspecialchars($_POST['email'] ?? '');
        $tempat_lahir = htmlspecialchars($_POST['tempat_lahir'] ?? '');
        $tanggal_lahir = htmlspecialchars($_POST['tanggal_lahir'] ?? '');
        
        $stmt = $pdo->prepare("UPDATE siswa SET alamat=?, no_hp=?, email=?, tempat_lahir=?, tanggal_lahir=? WHERE id=?");
        if ($stmt->execute([$alamat, $no_hp, $email, $tempat_lahir, $tanggal_lahir, $siswa_id])) {
            header("Location: index.php?success=profil");
            exit;
        } else {
            header("Location: index.php?error=1");
            exit;
        }
    } elseif ($_POST['action'] == 'ganti_password') {
        $old_pass = $_POST['old_password'];
        $new_pass = $_POST['new_password'];
        $confirm = $_POST['konfirmasi'];
        
        if ($new_pass !== $confirm) {
            header("Location: index.php?error=confirm");
            exit;
        }
        
        $stmt_user = $pdo->prepare("SELECT password FROM users WHERE id = ?");
        $stmt_user->execute([$user_id]);
        $user = $stmt_user->fetch();
        
        if (password_verify($old_pass, $user['password'])) {
            $hashed = password_hash($new_pass, PASSWORD_DEFAULT);
            $stmt_upd = $pdo->prepare("UPDATE users SET password=? WHERE id=?");
            if ($stmt_upd->execute([$hashed, $user_id])) {
                header("Location: index.php?success=password");
                exit;
            }
        } else {
            header("Location: index.php?error=oldpass");
            exit;
        }
        header("Location: index.php?error=1");
        exit;
    }
}

include '../../includes/header.php';

// Get Siswa Profile
$stmt = $pdo->prepare("SELECT s.*, j.nama_jurusan, k.nama_kelas 
                       FROM siswa s 
                       LEFT JOIN jurusan j ON s.jurusan_id = j.id 
                       LEFT JOIN kelas k ON s.kelas_id = k.id 
                       WHERE s.id = ?");
$stmt->execute([$siswa_id]);
$siswa = $stmt->fetch();

// Get PKL Info
$stmt_pkl = $pdo->prepare("SELECT t.nama_perusahaan as nama_instansi, t.alamat as alamat_instansi,
                           g.nama_guru as nama_guru, p.tahun_ajaran
                           FROM penempatan_pkl pm
                           JOIN kelompok_pkl kp ON pm.kelompok_id = kp.id
                           JOIN tempat_pkl t ON kp.tempat_id = t.id
                           JOIN guru g ON kp.guru_id = g.id
                           JOIN periode_pkl p ON kp.periode_id = p.id
                           WHERE pm.siswa_id = ?");
$stmt_pkl->execute([$siswa_id]);
$pkl_info = $stmt_pkl->fetch();
?>

<div class="d-flex justify-content-between align-items-center mb-5">
    <h3 class="card-title text-dark fw-bolder mb-0">Profil & Informasi PKL Siswa</h3>
</div>

<div class="row g-5">
    <div class="col-lg-8">
        <div class="card shadow-sm mb-5">
            <div class="card-header border-0 pt-5">
                <h4 class="card-title fw-bolder fs-4 text-dark mb-0"><i class="fas fa-user-circle me-2 text-primary"></i>Data Pribadi & Akademik</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-row-dashed table-row-gray-200 align-middle gs-0 gy-3 fs-6">
                        <tr><th width="30%" class="text-gray-600 fw-bold">NIS</th><td>: <span class="fw-bolder text-dark"><?= htmlspecialchars($siswa['nis'] ?? '-') ?></span></td></tr>
                        <tr><th class="text-gray-600 fw-bold">NISN</th><td>: <?= htmlspecialchars($siswa['nisn'] ?? '-') ?></td></tr>
                        <tr><th class="text-gray-600 fw-bold">Nama Lengkap</th><td>: <span class="fw-bolder text-dark"><?= htmlspecialchars($siswa['nama_lengkap'] ?? '-') ?></span></td></tr>
                        <tr><th class="text-gray-600 fw-bold">Jenis Kelamin</th><td>: <?= ($siswa['jk'] ?? '') == 'L' ? 'Laki-laki' : 'Perempuan' ?></td></tr>
                        <tr><th class="text-gray-600 fw-bold">Tempat, Tgl Lahir</th><td>: <?= htmlspecialchars($siswa['tempat_lahir'] ?? '-') ?>, <?= ($siswa['tanggal_lahir']) ? date('d/m/Y', strtotime($siswa['tanggal_lahir'])) : '-' ?></td></tr>
                        <tr><th class="text-gray-600 fw-bold">Alamat</th><td>: <?= htmlspecialchars($siswa['alamat'] ?? '-') ?></td></tr>
                        <tr><th class="text-gray-600 fw-bold">No HP</th><td>: <?= htmlspecialchars($siswa['no_hp'] ?? '-') ?></td></tr>
                        <tr><th class="text-gray-600 fw-bold">Email</th><td>: <?= htmlspecialchars($siswa['email'] ?? '-') ?></td></tr>
                        <tr><th class="text-gray-600 fw-bold">Jurusan</th><td>: <span class="badge badge-light-primary"><?= htmlspecialchars($siswa['nama_jurusan'] ?? '-') ?></span></td></tr>
                        <tr><th class="text-gray-600 fw-bold">Kelas</th><td>: <span class="badge badge-light-info"><?= htmlspecialchars($siswa['nama_kelas'] ?? '-') ?></span></td></tr>
                    </table>
                </div>
                <div class="d-flex flex-wrap gap-2 mt-4 pt-3 border-top">
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalEdit">
                        <i class="fas fa-edit me-1"></i> Edit Profil
                    </button>
                    <button class="btn btn-light-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalPassword">
                        <i class="fas fa-key me-1"></i> Ganti Password
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow-sm mb-5">
            <div class="card-header border-0 pt-5">
                <h4 class="card-title fw-bolder fs-4 text-dark mb-0"><i class="fas fa-ship me-2 text-primary"></i>Informasi PKL</h4>
            </div>
                <div class="card-body">
                    <?php if ($pkl_info): ?>
                        <div class="mb-3">
                            <small class="text-muted d-block">Tempat PKL:</small>
                            <strong><?= htmlspecialchars($pkl_info['nama_instansi']) ?></strong><br>
                            <small><?= htmlspecialchars($pkl_info['alamat_instansi']) ?></small>
                        </div>
                        <div class="mb-3">
                            <small class="text-muted d-block">Guru Pembimbing:</small>
                            <strong><?= htmlspecialchars($pkl_info['nama_guru']) ?></strong>
                        </div>
                        <div>
                            <small class="text-muted d-block">Periode / Tahun Ajaran:</small>
                            <strong><?= htmlspecialchars($pkl_info['tahun_ajaran']) ?></strong>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info rounded-1 small mb-0">
                            Anda belum ditempatkan pada kelompok PKL manapun.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
</div>

<!-- Modal Edit Profil -->
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-1">
            <div class="modal-header bg-dark text-white rounded-top-1">
                <h5 class="modal-title">Edit Profil</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="post">
                <div class="modal-body">
                    <div class="alert alert-warning small rounded-1">
                        Catatan: NIS dan Nama tidak dapat diubah. Hubungi admin jika terdapat kesalahan data.
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" class="form-control" value="<?= htmlspecialchars($siswa['tempat_lahir'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" class="form-control" value="<?= htmlspecialchars($siswa['tanggal_lahir'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="2"><?= htmlspecialchars($siswa['alamat'] ?? '') ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">No HP</label>
                        <input type="text" name="no_hp" class="form-control" value="<?= htmlspecialchars($siswa['no_hp'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($siswa['email'] ?? '') ?>">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm rounded-1" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="action" value="edit_profil" class="btn btn-primary btn-sm rounded-1">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Ganti Password -->
<div class="modal fade" id="modalPassword" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-1">
            <div class="modal-header bg-dark text-white rounded-top-1">
                <h5 class="modal-title">Ganti Password</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="post">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Password Lama</label>
                        <input type="password" name="old_password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password Baru</label>
                        <input type="password" name="new_password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Konfirmasi Password Baru</label>
                        <input type="password" name="konfirmasi" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm rounded-1" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="action" value="ganti_password" class="btn btn-primary btn-sm rounded-1">Update Password</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php if(isset($_GET['success'])): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    let title = 'Berhasil';
    let text = '<?= $_GET['success'] == 'password' ? 'Password berhasil diubah.' : 'Profil berhasil diupdate.' ?>';
    Swal.fire({
        icon: 'success',
        title: title,
        text: text,
        showConfirmButton: false,
        timer: 1500
    }).then(() => { window.location.href = 'index.php'; });
});
</script>
<?php endif; ?>

<?php if(isset($_GET['error'])): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    let msg = 'Terjadi kesalahan.';
    <?php if($_GET['error'] == 'confirm') echo "msg = 'Konfirmasi password tidak cocok.';"; ?>
    <?php if($_GET['error'] == 'oldpass') echo "msg = 'Password lama salah.';"; ?>
    Swal.fire({
        icon: 'error',
        title: 'Error',
        text: msg,
        showConfirmButton: true
    }).then(() => { window.location.href = 'index.php'; });
});
</script>
<?php endif; ?>

<?php include '../../includes/footer.php'; ?>




