<?php
$host = 'localhost';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Create DB
    $pdo->exec("CREATE DATABASE IF NOT EXISTS db_monitoring_pkl");
    $pdo->exec("USE db_monitoring_pkl");

    // Drop tables if exists
    $pdo->exec("SET FOREIGN_KEY_CHECKS=0;");
    $tables = ['users', 'jurusan', 'kelas', 'guru', 'siswa', 'tempat_pkl', 'periode_pkl', 'kelompok_pkl', 'penempatan_pkl', 'logbook', 'absensi', 'dokumentasi', 'penilaian'];
    foreach ($tables as $t) {
        $pdo->exec("DROP TABLE IF EXISTS $t");
    }
    $pdo->exec("SET FOREIGN_KEY_CHECKS=1;");

    // Create Tables
    $sql = "
    CREATE TABLE users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        role ENUM('admin', 'guru', 'siswa') NOT NULL,
        nama_lengkap VARCHAR(100) NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    );

    CREATE TABLE jurusan (
        id INT AUTO_INCREMENT PRIMARY KEY,
        kode_jurusan VARCHAR(20) NOT NULL,
        nama_jurusan VARCHAR(100) NOT NULL
    );

    CREATE TABLE kelas (
        id INT AUTO_INCREMENT PRIMARY KEY,
        jurusan_id INT NOT NULL,
        nama_kelas VARCHAR(50) NOT NULL,
        FOREIGN KEY (jurusan_id) REFERENCES jurusan(id) ON DELETE CASCADE
    );

    CREATE TABLE guru (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        nip VARCHAR(30) UNIQUE,
        nama_guru VARCHAR(100) NOT NULL,
        jk ENUM('L', 'P') NOT NULL,
        no_hp VARCHAR(20),
        email VARCHAR(50),
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    );

    CREATE TABLE siswa (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        nis VARCHAR(20) UNIQUE NOT NULL,
        nisn VARCHAR(20) UNIQUE,
        nama_lengkap VARCHAR(100) NOT NULL,
        jk ENUM('L', 'P') NOT NULL,
        tempat_lahir VARCHAR(50),
        tanggal_lahir DATE,
        alamat TEXT,
        no_hp VARCHAR(20),
        email VARCHAR(50),
        jurusan_id INT NOT NULL,
        kelas_id INT NOT NULL,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (jurusan_id) REFERENCES jurusan(id) ON DELETE RESTRICT,
        FOREIGN KEY (kelas_id) REFERENCES kelas(id) ON DELETE RESTRICT
    );

    CREATE TABLE tempat_pkl (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nama_perusahaan VARCHAR(100) NOT NULL,
        alamat TEXT NOT NULL,
        kota VARCHAR(50) NOT NULL,
        pembimbing_lapangan VARCHAR(100),
        jabatan VARCHAR(50),
        no_hp VARCHAR(20),
        email VARCHAR(50),
        deskripsi TEXT
    );

    CREATE TABLE periode_pkl (
        id INT AUTO_INCREMENT PRIMARY KEY,
        tahun_ajaran VARCHAR(20) NOT NULL,
        tanggal_mulai DATE NOT NULL,
        tanggal_selesai DATE NOT NULL,
        status ENUM('aktif', 'selesai') DEFAULT 'aktif'
    );

    CREATE TABLE kelompok_pkl (
        id INT AUTO_INCREMENT PRIMARY KEY,
        kode_kelompok VARCHAR(50) UNIQUE NOT NULL,
        periode_id INT NOT NULL,
        guru_id INT NOT NULL,
        tempat_id INT NOT NULL,
        status ENUM('aktif', 'selesai') DEFAULT 'aktif',
        FOREIGN KEY (periode_id) REFERENCES periode_pkl(id) ON DELETE RESTRICT,
        FOREIGN KEY (guru_id) REFERENCES guru(id) ON DELETE RESTRICT,
        FOREIGN KEY (tempat_id) REFERENCES tempat_pkl(id) ON DELETE RESTRICT
    );

    CREATE TABLE penempatan_pkl (
        id INT AUTO_INCREMENT PRIMARY KEY,
        kelompok_id INT NOT NULL,
        siswa_id INT NOT NULL,
        FOREIGN KEY (kelompok_id) REFERENCES kelompok_pkl(id) ON DELETE CASCADE,
        FOREIGN KEY (siswa_id) REFERENCES siswa(id) ON DELETE CASCADE,
        UNIQUE(kelompok_id, siswa_id)
    );

    CREATE TABLE logbook (
        id INT AUTO_INCREMENT PRIMARY KEY,
        siswa_id INT NOT NULL,
        tanggal DATE NOT NULL,
        jam_mulai TIME NOT NULL,
        jam_selesai TIME NOT NULL,
        kegiatan TEXT NOT NULL,
        hasil TEXT NOT NULL,
        kendala TEXT,
        solusi TEXT,
        dokumentasi VARCHAR(255),
        status ENUM('menunggu', 'disetujui', 'ditolak') DEFAULT 'menunggu',
        catatan_guru TEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (siswa_id) REFERENCES siswa(id) ON DELETE CASCADE
    );

    CREATE TABLE absensi (
        id INT AUTO_INCREMENT PRIMARY KEY,
        siswa_id INT NOT NULL,
        tanggal DATE NOT NULL,
        jam_masuk TIME NOT NULL,
        status ENUM('hadir', 'izin', 'sakit', 'alpa') NOT NULL,
        keterangan TEXT,
        dokumentasi VARCHAR(255),
        FOREIGN KEY (siswa_id) REFERENCES siswa(id) ON DELETE CASCADE
    );

    CREATE TABLE dokumentasi (
        id INT AUTO_INCREMENT PRIMARY KEY,
        siswa_id INT NOT NULL,
        tanggal DATE NOT NULL,
        judul VARCHAR(255) NOT NULL,
        deskripsi TEXT,
        foto VARCHAR(255) NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (siswa_id) REFERENCES siswa(id) ON DELETE CASCADE
    );

    CREATE TABLE penilaian (
        id INT AUTO_INCREMENT PRIMARY KEY,
        siswa_id INT NOT NULL,
        guru_id INT NOT NULL,
        kedisiplinan DECIMAL(5,2) NOT NULL,
        tanggung_jawab DECIMAL(5,2) NOT NULL,
        kerja_sama DECIMAL(5,2) NOT NULL,
        keterampilan DECIMAL(5,2) NOT NULL,
        sikap DECIMAL(5,2) NOT NULL,
        kehadiran DECIMAL(5,2) NOT NULL,
        nilai_akhir DECIMAL(5,2) NOT NULL,
        predikat VARCHAR(2) NOT NULL,
        catatan TEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (siswa_id) REFERENCES siswa(id) ON DELETE CASCADE,
        FOREIGN KEY (guru_id) REFERENCES guru(id) ON DELETE RESTRICT
    );
    ";
    $pdo->exec($sql);

    // Insert Users
    $admin_pass = password_hash('admin123', PASSWORD_DEFAULT);
    $guru_pass = password_hash('guru123', PASSWORD_DEFAULT);
    $siswa_pass = password_hash('siswa123', PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO users (username, password, role, nama_lengkap) VALUES (?, ?, ?, ?)");
    
    // Admin
    $stmt->execute(['admin', $admin_pass, 'admin', 'Administrator']);
    
    // Guru 1 & 2
    $stmt->execute(['guru01', $guru_pass, 'guru', 'Budi Santoso, S.Pd']);
    $guru01_id = $pdo->lastInsertId();
    $stmt->execute(['guru02', $guru_pass, 'guru', 'Siti Aminah, M.T']);
    $guru02_id = $pdo->lastInsertId();

    // Siswa 1 to 10
    $siswa_ids = [];
    for ($i=1; $i<=10; $i++) {
        $uname = 'siswa' . str_pad($i, 2, '0', STR_PAD_LEFT);
        $nama = 'Siswa Dummy ' . $i;
        $stmt->execute([$uname, $siswa_pass, 'siswa', $nama]);
        $siswa_ids[] = $pdo->lastInsertId();
    }

    // Insert Jurusan
    $stmt = $pdo->prepare("INSERT INTO jurusan (kode_jurusan, nama_jurusan) VALUES (?, ?)");
    $stmt->execute(['TKN', 'Teknik Kapal Niaga']);
    $jurusan_tkn = $pdo->lastInsertId();
    $stmt->execute(['NKN', 'Nautika Kapal Niaga']);
    $jurusan_nkn = $pdo->lastInsertId();

    // Insert Kelas
    $stmt = $pdo->prepare("INSERT INTO kelas (jurusan_id, nama_kelas) VALUES (?, ?)");
    $stmt->execute([$jurusan_tkn, 'X TKN 1']);
    $kelas_tkn = $pdo->lastInsertId();
    $stmt->execute([$jurusan_nkn, 'X NKN 1']);
    $kelas_nkn = $pdo->lastInsertId();

    // Insert Guru Detail
    $stmt = $pdo->prepare("INSERT INTO guru (user_id, nip, nama_guru, jk, no_hp, email) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$guru01_id, '198001012010011001', 'Budi Santoso, S.Pd', 'L', '081234567890', 'budi@sekolah.com']);
    $g1 = $pdo->lastInsertId();
    $stmt->execute([$guru02_id, '198502022012022002', 'Siti Aminah, M.T', 'P', '081234567891', 'siti@sekolah.com']);
    $g2 = $pdo->lastInsertId();

    // Insert Siswa Detail
    $stmt = $pdo->prepare("INSERT INTO siswa (user_id, nis, nisn, nama_lengkap, jk, tempat_lahir, tanggal_lahir, alamat, no_hp, jurusan_id, kelas_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    foreach ($siswa_ids as $idx => $uid) {
        $j_id = ($idx < 5) ? $jurusan_tkn : $jurusan_nkn;
        $k_id = ($idx < 5) ? $kelas_tkn : $kelas_nkn;
        $jk = ($idx % 2 == 0) ? 'L' : 'P';
        $nis = '100' . $idx;
        $nisn = '00000000' . $idx;
        $nama = 'Siswa Dummy ' . ($idx + 1);
        $stmt->execute([$uid, $nis, $nisn, $nama, $jk, 'Bombana', '2005-01-01', 'Alamat Dummy', '0811111111', $j_id, $k_id]);
    }

    // Insert Tempat PKL
    $stmt = $pdo->prepare("INSERT INTO tempat_pkl (nama_perusahaan, alamat, kota, pembimbing_lapangan, jabatan) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute(['PT. Pelayaran Nasional', 'Jl. Pelabuhan No. 1', 'Makassar', 'Andi', 'Manager Ops']);
    $t1 = $pdo->lastInsertId();
    $stmt->execute(['PT. Samudera Indonesia', 'Jl. Yos Sudarso', 'Kendari', 'Budi', 'Supervisor']);
    $t2 = $pdo->lastInsertId();
    $stmt->execute(['CV. Niaga Bahari', 'Jl. Perintis Kemerdekaan', 'Bau-Bau', 'Candra', 'Direktur']);
    $t3 = $pdo->lastInsertId();

    // Insert Periode PKL
    $stmt = $pdo->prepare("INSERT INTO periode_pkl (tahun_ajaran, tanggal_mulai, tanggal_selesai, status) VALUES (?, ?, ?, ?)");
    $stmt->execute(['2025/2026', '2026-07-01', '2026-10-31', 'aktif']);
    $p1 = $pdo->lastInsertId();

    // Insert Kelompok PKL
    $stmt = $pdo->prepare("INSERT INTO kelompok_pkl (kode_kelompok, periode_id, guru_id, tempat_id) VALUES (?, ?, ?, ?)");
    $stmt->execute(['KEL-001', $p1, $g1, $t1]);
    $k1 = $pdo->lastInsertId();
    $stmt->execute(['KEL-002', $p1, $g2, $t2]);
    $k2 = $pdo->lastInsertId();

    // Insert Penempatan
    $stmt = $pdo->prepare("INSERT INTO penempatan_pkl (kelompok_id, siswa_id) VALUES (?, ?)");
    // Siswa 1 & 2 ke Kelompok 1
    $stmt->execute([$k1, 1]);
    $stmt->execute([$k1, 2]);
    // Siswa 3 & 4 ke Kelompok 2
    $stmt->execute([$k2, 3]);
    $stmt->execute([$k2, 4]);

    echo "Database setup completed successfully!";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
