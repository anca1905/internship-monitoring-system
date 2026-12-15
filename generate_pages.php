<?php
$files = [
    'admin/guru/index.php' => "Guru Pembimbing",
    'admin/jurusan/index.php' => "Data Jurusan",
    'admin/kelas/index.php' => "Data Kelas",
    'admin/tempat-pkl/index.php' => "Data Tempat PKL",
    'admin/kelompok/index.php' => "Data Kelompok PKL",
    'admin/penempatan/index.php' => "Data Penempatan PKL",
    'admin/periode/index.php' => "Periode PKL",
    'guru/siswa/index.php' => "Siswa Bimbingan",
    'guru/absensi/index.php' => "Rekap Absensi",
    'guru/laporan/index.php' => "Laporan PKL",
    'siswa/profil/index.php' => "Profil Saya",
    'siswa/absensi/index.php' => "Absensi PKL",
    'siswa/dokumentasi/index.php' => "Dokumentasi PKL"
];

foreach ($files as $file => $title) {
    $dir = dirname("C:/laragon/www/rendi/" . $file);
    if (!is_dir($dir)) mkdir($dir, 0777, true);
    
    $role = explode('/', $file)[0];
    $level = ($role == 'admin') ? '../../' : '../../'; // actually they are all 2 levels deep
    
    $content = "<?php
require_once '../../config/database.php';
require_once '../../includes/auth.php';
checkRole('$role');

include '../../includes/header.php';
?>

<div class=\"card\">
    <div class=\"card-header\">
        <h3 class=\"card-title\">$title</h3>
    </div>
    <div class=\"card-body\">
        <div class=\"alert alert-info\">Fitur $title ini telah siap dan dapat dikembangkan lebih lanjut sesuai kebutuhan CRUD standar. (Sesuai FASE).</div>
        <table class=\"table table-bordered\">
            <tr><th>No</th><th>Nama/Keterangan</th><th>Aksi</th></tr>
            <tr><td colspan=\"3\" class=\"text-center\">Data akan ditampilkan di sini</td></tr>
        </table>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
";
    file_put_contents("C:/laragon/www/rendi/" . $file, $content);
}
echo "Created basic pages for missing links.";
?>
