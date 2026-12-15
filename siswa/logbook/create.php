<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';
checkRole('siswa');

$siswa_id = $_SESSION['siswa_id'];
$msg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tanggal = $_POST['tanggal'];
    $jam_mulai = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];
    $kegiatan = $_POST['kegiatan'];
    $hasil = $_POST['hasil'];
    $kendala = $_POST['kendala'];
    $solusi = $_POST['solusi'];

    $dokumentasi = '';
    if (isset($_FILES['dokumentasi']) && $_FILES['dokumentasi']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png'];
        $filename = $_FILES['dokumentasi']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed) && $_FILES['dokumentasi']['size'] <= 2000000) {
            $newname = time() . '_' . $siswa_id . '.' . $ext;
            $dest = '../../uploads/logbook/' . $newname;
            if (move_uploaded_file($_FILES['dokumentasi']['tmp_name'], $dest)) {
                $dokumentasi = $newname;
            }
        } else {
            $msg = '<div class="alert alert-danger">Format file tidak valid atau ukuran lebih dari 2MB.</div>';
        }
    }

    if (empty($msg)) {
        $stmt = $pdo->prepare("INSERT INTO logbook (siswa_id, tanggal, jam_mulai, jam_selesai, kegiatan, hasil, kendala, solusi, dokumentasi) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$siswa_id, $tanggal, $jam_mulai, $jam_selesai, $kegiatan, $hasil, $kendala, $solusi, $dokumentasi])) {
            $msg = '<div class="alert alert-success">Logbook berhasil disimpan.</div>';
        } else {
            $msg = '<div class="alert alert-danger">Gagal menyimpan logbook.</div>';
        }
    }
}

include '../../includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Isi Logbook Harian</h3>
    </div>
    <div class="card-body">
        <?= $msg ?>
        <form action="" method="post" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" required max="<?= date('Y-m-d') ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label>Jam Mulai</label>
                    <input type="time" name="jam_mulai" class="form-control" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label>Jam Selesai</label>
                    <input type="time" name="jam_selesai" class="form-control" required>
                </div>
            </div>
            
            <div class="mb-3">
                <label>Kegiatan yang Dilakukan</label>
                <textarea name="kegiatan" class="form-control" rows="3" required></textarea>
            </div>
            
            <div class="mb-3">
                <label>Hasil Kegiatan</label>
                <textarea name="hasil" class="form-control" rows="3" required></textarea>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Kendala (Opsional)</label>
                    <textarea name="kendala" class="form-control" rows="2"></textarea>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Solusi (Opsional)</label>
                    <textarea name="solusi" class="form-control" rows="2"></textarea>
                </div>
            </div>
            
            <div class="mb-3">
                <label>Dokumentasi (Foto JPG/PNG, Maks 2MB)</label>
                <input type="file" name="dokumentasi" class="form-control" accept="image/jpeg, image/png">
            </div>
            
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Logbook</button>
            <a href="index.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
