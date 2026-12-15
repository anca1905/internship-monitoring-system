<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';
checkRole('admin');


$conn = $pdo;

// --- HANDLE POST REQUESTS ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];

        if ($action === 'tambah') {
            $nis = htmlspecialchars($_POST['nis'] ?? '');
            $nisn = htmlspecialchars($_POST['nisn'] ?? '');
            $nama_lengkap = htmlspecialchars($_POST['nama_lengkap'] ?? '');
            $jk = htmlspecialchars($_POST['jk'] ?? '');
            $tempat_lahir = htmlspecialchars($_POST['tempat_lahir'] ?? '');
            $tanggal_lahir = htmlspecialchars($_POST['tanggal_lahir'] ?? '');
            $alamat = htmlspecialchars($_POST['alamat'] ?? '');
            $no_hp = htmlspecialchars($_POST['no_hp'] ?? '');
            $email = htmlspecialchars($_POST['email'] ?? '');
            $jurusan_id = htmlspecialchars($_POST['jurusan_id'] ?? '') ?: null;
            $kelas_id = htmlspecialchars($_POST['kelas_id'] ?? '') ?: null;
            
            $username = htmlspecialchars($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';

            if (empty($nis) || empty($nama_lengkap) || empty($username) || empty($password)) {
                header("Location: index.php?error=" . urlencode("Data wajib belum lengkap"));
                exit;
            }
            if (strlen($password) < 6) {
                header("Location: index.php?error=" . urlencode("Password minimal 6 karakter"));
                exit;
            }

            try {
                $conn->beginTransaction();

                // Cek username
                $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
                $stmt->execute([$username]);
                if ($stmt->rowCount() > 0) {
                    throw new Exception("Username sudah digunakan");
                }

                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                // Insert User
                $stmt = $conn->prepare("INSERT INTO users (username, password, role, nama_lengkap) VALUES (?, ?, 'siswa', ?)");
                $stmt->execute([$username, $hashed_password, $nama_lengkap]);
                $user_id = $conn->lastInsertId();

                // Insert Siswa
                $stmt = $conn->prepare("INSERT INTO siswa (user_id, nis, nisn, nama_lengkap, jk, tempat_lahir, tanggal_lahir, alamat, no_hp, email, jurusan_id, kelas_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([
                    $user_id, $nis, $nisn, $nama_lengkap, $jk, $tempat_lahir, 
                    $tanggal_lahir ?: null, $alamat, $no_hp, $email, $jurusan_id, $kelas_id
                ]);

                $conn->commit();
                header("Location: index.php?success=" . urlencode("Data berhasil ditambahkan"));
                exit;
            } catch (Exception $e) {
                $conn->rollBack();
                $err = $e->getMessage();
                header("Location: index.php?error=" . urlencode($err));
                exit;
            }
        } elseif ($action === 'edit') {
            $id = $_POST['id'] ?? '';
            $user_id = $_POST['user_id'] ?? '';
            $nis = htmlspecialchars($_POST['nis'] ?? '');
            $nisn = htmlspecialchars($_POST['nisn'] ?? '');
            $nama_lengkap = htmlspecialchars($_POST['nama_lengkap'] ?? '');
            $jk = htmlspecialchars($_POST['jk'] ?? '');
            $tempat_lahir = htmlspecialchars($_POST['tempat_lahir'] ?? '');
            $tanggal_lahir = htmlspecialchars($_POST['tanggal_lahir'] ?? '');
            $alamat = htmlspecialchars($_POST['alamat'] ?? '');
            $no_hp = htmlspecialchars($_POST['no_hp'] ?? '');
            $email = htmlspecialchars($_POST['email'] ?? '');
            $jurusan_id = htmlspecialchars($_POST['jurusan_id'] ?? '') ?: null;
            $kelas_id = htmlspecialchars($_POST['kelas_id'] ?? '') ?: null;
            
            $username = htmlspecialchars($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';

            if (empty($id) || empty($user_id) || empty($nis) || empty($nama_lengkap) || empty($username)) {
                header("Location: index.php?error=" . urlencode("Data wajib belum lengkap"));
                exit;
            }

            try {
                $conn->beginTransaction();

                // Cek username
                $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? AND id != ?");
                $stmt->execute([$username, $user_id]);
                if ($stmt->rowCount() > 0) {
                    throw new Exception("Username sudah digunakan");
                }

                if (!empty($password)) {
                    if (strlen($password) < 6) {
                        throw new Exception("Password minimal 6 karakter");
                    }
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $conn->prepare("UPDATE users SET username = ?, password = ?, nama_lengkap = ? WHERE id = ?");
                    $stmt->execute([$username, $hashed_password, $nama_lengkap, $user_id]);
                } else {
                    $stmt = $conn->prepare("UPDATE users SET username = ?, nama_lengkap = ? WHERE id = ?");
                    $stmt->execute([$username, $nama_lengkap, $user_id]);
                }

                // Update Siswa
                $stmt = $conn->prepare("UPDATE siswa SET nis = ?, nisn = ?, nama_lengkap = ?, jk = ?, tempat_lahir = ?, tanggal_lahir = ?, alamat = ?, no_hp = ?, email = ?, jurusan_id = ?, kelas_id = ? WHERE id = ?");
                $stmt->execute([
                    $nis, $nisn, $nama_lengkap, $jk, $tempat_lahir, 
                    $tanggal_lahir ?: null, $alamat, $no_hp, $email, $jurusan_id, $kelas_id, $id
                ]);

                $conn->commit();
                header("Location: index.php?success=" . urlencode("Data berhasil diubah"));
                exit;
            } catch (Exception $e) {
                $conn->rollBack();
                $err = $e->getMessage();
                header("Location: index.php?error=" . urlencode($err));
                exit;
            }
        }
    }
}

// --- HANDLE DELETE (GET REQUEST) ---
if (isset($_GET['delete'])) {
    $user_id = $_GET['delete'];
    try {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        header("Location: index.php?success=" . urlencode("Data berhasil dihapus"));
        exit;
    } catch (Exception $e) {
        $err = $e->getMessage();
        header("Location: index.php?error=" . urlencode($err));
        exit;
    }
}

// --- FETCH DATA FOR DISPLAY ---

// Get all jurusan
$stmtJurusan = $conn->query("SELECT * FROM jurusan ORDER BY nama_jurusan ASC");
$allJurusan = $stmtJurusan->fetchAll(PDO::FETCH_ASSOC);

// Get all kelas
$stmtKelas = $conn->query("SELECT * FROM kelas ORDER BY nama_kelas ASC");
$allKelas = $stmtKelas->fetchAll(PDO::FETCH_ASSOC);
$allKelasJson = json_encode($allKelas);

// Filter
$search = $_GET['search'] ?? '';
$filter_jurusan = $_GET['jurusan'] ?? '';

$query = "SELECT s.*, j.nama_jurusan, k.nama_kelas, u.username 
          FROM siswa s 
          LEFT JOIN jurusan j ON s.jurusan_id = j.id 
          LEFT JOIN kelas k ON s.kelas_id = k.id 
          LEFT JOIN users u ON s.user_id = u.id 
          WHERE 1=1";
$params = [];

if (!empty($search)) {
    $query .= " AND (s.nama_lengkap LIKE ? OR s.nis LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if (!empty($filter_jurusan)) {
    $query .= " AND s.jurusan_id = ?";
    $params[] = $filter_jurusan;
}

$query .= " ORDER BY s.nama_lengkap ASC";
$stmtSiswa = $conn->prepare($query);
$stmtSiswa->execute($params);
$siswaList = $stmtSiswa->fetchAll(PDO::FETCH_ASSOC);
$totalSiswa = count($siswaList);

include '../../includes/header.php';
?>

<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="m-0 text-dark">Manajemen Siswa</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="<?= $base_url ?>/admin/dashboard.php" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Data Siswa</li>
            </ol>
        </nav>
    </div>

    <!-- Alert Messages via SweetAlert2 -->
    <?php if (isset($_GET['success'])): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: '<?= htmlspecialchars($_GET['success']) ?>',
                showConfirmButton: false,
                timer: 1500
            }).then(() => {
                window.history.replaceState(null, null, window.location.pathname);
            });
        });
    </script>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: '<?= htmlspecialchars($_GET['error']) ?>',
                confirmButtonColor: '#343a40'
            }).then(() => {
                window.history.replaceState(null, null, window.location.pathname);
            });
        });
    </script>
    <?php endif; ?>

    <div class="card shadow-sm border-0" style="border-radius: 3px;">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold" style="color: #343a40;">
                <i class="fas fa-users me-2"></i>Total Siswa: <span class="badge bg-secondary"><?= $totalSiswa ?></span>
            </h6>
            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah" style="background: #0d47a1; border: none; border-radius: 3px;">
                <i class="fas fa-plus-circle me-1"></i> Tambah Siswa
            </button>
        </div>
        <div class="card-body">
            
            <!-- Filters -->
            <form method="get" class="row g-2 mb-4">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari Nama atau NIS..." value="<?= htmlspecialchars($search) ?>" style="border-radius: 3px;">
                </div>
                <div class="col-md-3">
                    <select name="jurusan" class="form-select form-select-sm" style="border-radius: 3px;">
                        <option value="">Semua Jurusan</option>
                        <?php foreach($allJurusan as $j): ?>
                        <option value="<?= $j['id'] ?>" <?= $filter_jurusan == $j['id'] ? 'selected' : '' ?>><?= htmlspecialchars($j['nama_jurusan']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-secondary btn-sm w-100" style="border-radius: 3px;"><i class="fas fa-search me-1"></i> Filter</button>
                </div>
                <?php if(!empty($search) || !empty($filter_jurusan)): ?>
                <div class="col-md-2">
                    <a href="index.php" class="btn btn-outline-secondary btn-sm w-100" style="border-radius: 3px;"><i class="fas fa-sync me-1"></i> Reset</a>
                </div>
                <?php endif; ?>
            </form>

            <div class="table-responsive">
                <table class="table align-middle table-row-dashed fs-6 gy-5 init-datatable">
                    <thead class="table-light">
                        <tr class="text-start text-gray-800 fw-bolder fs-7 text-uppercase gs-0">
                            <th width="5%">No</th>
                            <th width="10%">NIS</th>
                            <th>Nama Lengkap</th>
                            <th width="5%">JK</th>
                            <th width="15%">Jurusan</th>
                            <th width="10%">Kelas</th>
                            <th width="15%">No HP</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($siswaList)): ?>
                        <tr>
                            <td colspan="8" class="text-center py-3 text-muted">Belum ada data siswa.</td>
                        </tr>
                        <?php else: ?>
                            <?php $no = 1; foreach ($siswaList as $row): ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td class="text-center"><?= htmlspecialchars($row['nis']) ?></td>
                                <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                                <td class="text-center"><?= htmlspecialchars($row['jk']) ?></td>
                                <td><?= htmlspecialchars($row['nama_jurusan'] ?? '-') ?></td>
                                <td class="text-center"><?= htmlspecialchars($row['nama_kelas'] ?? '-') ?></td>
                                <td class="text-center"><?= htmlspecialchars($row['no_hp'] ?: '-') ?></td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-info text-white" style="border-radius: 3px;" 
                                            onclick='openEditModal(<?= json_encode($row) ?>)'>
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-danger" style="border-radius: 3px;"
                                            onclick="confirmDelete('index.php?delete=<?= $row['user_id'] ?>', '<?= htmlspecialchars($row['nama_lengkap']) ?>')">
                                        <i class="fas fa-trash"></i>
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
</div>

<!-- Modal Tambah Data -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content" style="border-radius: 3px;">
            <div class="modal-header" style="background:#343a40; color:white; border-radius: 3px 3px 0 0;">
                <h5 class="modal-title fs-6">Tambah Data Siswa</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="post">
                <div class="modal-body">
                    <h6 class="text-primary mb-3" style="font-size: 0.95rem; border-bottom: 1px solid #ddd; padding-bottom: 5px;">Informasi Pribadi</h6>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small">NIS <span class="text-danger">*</span></label>
                            <input type="text" name="nis" class="form-control form-control-sm" required style="border-radius: 3px;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">NISN</label>
                            <input type="text" name="nisn" class="form-control form-control-sm" style="border-radius: 3px;">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="nama_lengkap" class="form-control form-control-sm" required style="border-radius: 3px;">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small">Jenis Kelamin</label>
                            <select name="jk" class="form-select form-select-sm" style="border-radius: 3px;">
                                <option value="">- Pilih -</option>
                                <option value="L">Laki-laki (L)</option>
                                <option value="P">Perempuan (P)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" class="form-control form-control-sm" style="border-radius: 3px;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" class="form-control form-control-sm" style="border-radius: 3px;">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label small">Alamat</label>
                            <textarea name="alamat" class="form-control form-control-sm" rows="2" style="border-radius: 3px;"></textarea>
                        </div>
                    </div>

                    <h6 class="text-primary mb-3" style="font-size: 0.95rem; border-bottom: 1px solid #ddd; padding-bottom: 5px;">Kontak & Akademik</h6>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small">No HP</label>
                            <input type="text" name="no_hp" class="form-control form-control-sm" style="border-radius: 3px;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">Email</label>
                            <input type="email" name="email" class="form-control form-control-sm" style="border-radius: 3px;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">Jurusan</label>
                            <select name="jurusan_id" id="tambah_jurusan_id" class="form-select form-select-sm" style="border-radius: 3px;">
                                <option value="">- Pilih Jurusan -</option>
                                <?php foreach($allJurusan as $j): ?>
                                <option value="<?= $j['id'] ?>"><?= htmlspecialchars($j['nama_jurusan']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">Kelas</label>
                            <select name="kelas_id" id="tambah_kelas_id" class="form-select form-select-sm" style="border-radius: 3px;">
                                <option value="">- Pilih Kelas -</option>
                            </select>
                        </div>
                    </div>

                    <h6 class="text-primary mb-3" style="font-size: 0.95rem; border-bottom: 1px solid #ddd; padding-bottom: 5px;">Akun Pengguna</h6>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small">Username <span class="text-danger">*</span></label>
                            <input type="text" name="username" class="form-control form-control-sm" required style="border-radius: 3px;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">Password <span class="text-danger">*</span></label>
                            <input type="password" name="password" class="form-control form-control-sm" required minlength="6" style="border-radius: 3px;">
                            <div class="form-text" style="font-size: 0.75rem;">Minimal 6 karakter.</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="background: #f8f9fa;">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal" style="border-radius: 3px;">Batal</button>
                    <button type="submit" name="action" value="tambah" class="btn btn-primary btn-sm" style="background: #0d47a1; border: none; border-radius: 3px;">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Data -->
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content" style="border-radius: 3px;">
            <div class="modal-header" style="background:#343a40; color:white; border-radius: 3px 3px 0 0;">
                <h5 class="modal-title fs-6">Edit Data Siswa</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="post">
                <input type="hidden" name="id" id="edit_id">
                <input type="hidden" name="user_id" id="edit_user_id">
                <div class="modal-body">
                    <h6 class="text-primary mb-3" style="font-size: 0.95rem; border-bottom: 1px solid #ddd; padding-bottom: 5px;">Informasi Pribadi</h6>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small">NIS <span class="text-danger">*</span></label>
                            <input type="text" name="nis" id="edit_nis" class="form-control form-control-sm" required style="border-radius: 3px;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">NISN</label>
                            <input type="text" name="nisn" id="edit_nisn" class="form-control form-control-sm" style="border-radius: 3px;">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="nama_lengkap" id="edit_nama_lengkap" class="form-control form-control-sm" required style="border-radius: 3px;">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small">Jenis Kelamin</label>
                            <select name="jk" id="edit_jk" class="form-select form-select-sm" style="border-radius: 3px;">
                                <option value="">- Pilih -</option>
                                <option value="L">Laki-laki (L)</option>
                                <option value="P">Perempuan (P)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" id="edit_tempat_lahir" class="form-control form-control-sm" style="border-radius: 3px;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" id="edit_tanggal_lahir" class="form-control form-control-sm" style="border-radius: 3px;">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label small">Alamat</label>
                            <textarea name="alamat" id="edit_alamat" class="form-control form-control-sm" rows="2" style="border-radius: 3px;"></textarea>
                        </div>
                    </div>

                    <h6 class="text-primary mb-3" style="font-size: 0.95rem; border-bottom: 1px solid #ddd; padding-bottom: 5px;">Kontak & Akademik</h6>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small">No HP</label>
                            <input type="text" name="no_hp" id="edit_no_hp" class="form-control form-control-sm" style="border-radius: 3px;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">Email</label>
                            <input type="email" name="email" id="edit_email" class="form-control form-control-sm" style="border-radius: 3px;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">Jurusan</label>
                            <select name="jurusan_id" id="edit_jurusan_id" class="form-select form-select-sm" style="border-radius: 3px;">
                                <option value="">- Pilih Jurusan -</option>
                                <?php foreach($allJurusan as $j): ?>
                                <option value="<?= $j['id'] ?>"><?= htmlspecialchars($j['nama_jurusan']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">Kelas</label>
                            <select name="kelas_id" id="edit_kelas_id" class="form-select form-select-sm" style="border-radius: 3px;">
                                <option value="">- Pilih Kelas -</option>
                            </select>
                        </div>
                    </div>

                    <h6 class="text-primary mb-3" style="font-size: 0.95rem; border-bottom: 1px solid #ddd; padding-bottom: 5px;">Akun Pengguna</h6>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small">Username <span class="text-danger">*</span></label>
                            <input type="text" name="username" id="edit_username" class="form-control form-control-sm" required style="border-radius: 3px;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">Password Baru</label>
                            <input type="password" name="password" class="form-control form-control-sm" minlength="6" style="border-radius: 3px;">
                            <div class="form-text" style="font-size: 0.75rem;">Kosongkan jika tidak ingin mengubah password.</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="background: #f8f9fa;">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal" style="border-radius: 3px;">Batal</button>
                    <button type="submit" name="action" value="edit" class="btn btn-info btn-sm text-white" style="border-radius: 3px;">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const allKelas = <?= $allKelasJson ?>;

// Dependent Dropdown for Tambah Modal
document.getElementById('tambah_jurusan_id').addEventListener('change', function() {
    const jurusan_id = this.value;
    const kelasSelect = document.getElementById('tambah_kelas_id');
    kelasSelect.innerHTML = '<option value="">- Pilih Kelas -</option>';
    if (jurusan_id) {
        allKelas.filter(k => k.jurusan_id == jurusan_id).forEach(k => {
            kelasSelect.innerHTML += `<option value="${k.id}">${k.nama_kelas}</option>`;
        });
    }
});

// Dependent Dropdown for Edit Modal
document.getElementById('edit_jurusan_id').addEventListener('change', function() {
    const jurusan_id = this.value;
    const kelasSelect = document.getElementById('edit_kelas_id');
    kelasSelect.innerHTML = '<option value="">- Pilih Kelas -</option>';
    if (jurusan_id) {
        allKelas.filter(k => k.jurusan_id == jurusan_id).forEach(k => {
            kelasSelect.innerHTML += `<option value="${k.id}">${k.nama_kelas}</option>`;
        });
    }
});

function openEditModal(data) {
    document.getElementById('edit_id').value = data.id;
    document.getElementById('edit_user_id').value = data.user_id;
    document.getElementById('edit_nis').value = data.nis || '';
    document.getElementById('edit_nisn').value = data.nisn || '';
    document.getElementById('edit_nama_lengkap').value = data.nama_lengkap || '';
    document.getElementById('edit_jk').value = data.jk || '';
    document.getElementById('edit_tempat_lahir').value = data.tempat_lahir || '';
    document.getElementById('edit_tanggal_lahir').value = data.tanggal_lahir || '';
    document.getElementById('edit_alamat').value = data.alamat || '';
    document.getElementById('edit_no_hp').value = data.no_hp || '';
    document.getElementById('edit_email').value = data.email || '';
    document.getElementById('edit_username').value = data.username || '';
    
    // Set jurusan and trigger change to populate kelas
    const jurusanSelect = document.getElementById('edit_jurusan_id');
    jurusanSelect.value = data.jurusan_id || '';
    
    // Trigger change event to populate kelas options
    jurusanSelect.dispatchEvent(new Event('change'));
    
    // Set kelas value after options are populated
    setTimeout(() => {
        document.getElementById('edit_kelas_id').value = data.kelas_id || '';
    }, 50);

    new bootstrap.Modal(document.getElementById('modalEdit')).show();
}

function confirmDelete(url, nama) {
    Swal.fire({
        title: 'Hapus Data?',
        text: `Anda yakin ingin menghapus siswa "${nama}"? Data yang dihapus tidak dapat dikembalikan!`,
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

<?php include '../../includes/footer.php'; ?>


