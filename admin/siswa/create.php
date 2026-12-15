<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';
checkRole('admin');

$msg = '';

$jurusan = $pdo->query("SELECT * FROM jurusan")->fetchAll();
$kelas = $pdo->query("SELECT * FROM kelas")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nis = $_POST['nis'];
    $nama_lengkap = $_POST['nama_lengkap'];
    $jk = $_POST['jk'];
    $jurusan_id = $_POST['jurusan_id'];
    $kelas_id = $_POST['kelas_id'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    try {
        $pdo->beginTransaction();

        $stmtUser = $pdo->prepare("INSERT INTO users (username, password, role, nama_lengkap) VALUES (?, ?, 'siswa', ?)");
        $stmtUser->execute([$username, $password, $nama_lengkap]);
        $user_id = $pdo->lastInsertId();

        $stmtSiswa = $pdo->prepare("INSERT INTO siswa (user_id, nis, nama_lengkap, jk, jurusan_id, kelas_id) VALUES (?, ?, ?, ?, ?, ?)");
        $stmtSiswa->execute([$user_id, $nis, $nama_lengkap, $jk, $jurusan_id, $kelas_id]);

        $pdo->commit();
        header("Location: index.php");
        exit;
    } catch (PDOException $e) {
        $pdo->rollBack();
        $msg = '<div class="alert alert-danger">Gagal: ' . htmlspecialchars($e->getMessage()) . '</div>';
    }
}

include '../../includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Tambah Siswa</h3>
    </div>
    <div class="card-body">
        <?= $msg ?>
        <form method="post">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>NIS</label>
                    <input type="text" name="nis" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Jenis Kelamin</label>
                    <select name="jk" class="form-select" required>
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Jurusan</label>
                    <select name="jurusan_id" class="form-select" required>
                        <?php foreach($jurusan as $j): ?>
                            <option value="<?= $j['id'] ?>"><?= htmlspecialchars($j['nama_jurusan']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Kelas</label>
                    <select name="kelas_id" class="form-select" required>
                        <?php foreach($kelas as $k): ?>
                            <option value="<?= $k['id'] ?>"><?= htmlspecialchars($k['nama_kelas']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <hr>
            <h5>Informasi Akun</h5>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
