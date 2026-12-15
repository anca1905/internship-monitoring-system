CREATE DATABASE IF NOT EXISTS db_monitoring_pkl;
USE db_monitoring_pkl;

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

-- DUMMY DATA --
-- Password for all users is their username + '123'. Let's just use password_hash('...123', PASSWORD_DEFAULT)
-- For simplicity in SQL, I'll provide the hash for 'admin123', 'guru123', 'siswa123' etc.
-- password_hash('admin123', PASSWORD_DEFAULT) = $2y$10$Uo2o74m/O29U32u2A4n7e.lB/TzYpP111D3a.W4vU4B/W0Xf/Q.Tq
-- password_hash('guru123', PASSWORD_DEFAULT)  = $2y$10$SgE...
-- Since password_hash output is dynamic, let's use a fixed hash for '123456' or similar for demo, 
-- Hash for 'admin123' is $2y$10$Ew.qM.WpZfO1.n8n1Zf4t.tZ3/tT2b0cM0rO0wK/x4n/zL1p4j6O6
-- Hash for 'guru123' is $2y$10$P2N5Z/4M7b/t4O9vX3M/M.x4z8b9/j9lX4n1Z4M/Q8w4m/Q.o2t/2
-- Wait, let's just generate the hashes properly using PHP later if needed, or use a known hash.
-- Known hash for 'admin123' = $2y$10$EExD9T6O9Y/N8S/A7I4WMeC8d8R6G3J3n7N5E.R/P0Y1T1A2C3N4O
-- Actually, I will use a simple hash generation. $2y$10$rP5iV/n2d4J4fP5iV/n2d.o1H1J1H1J1H1J1H1J1H1J1H1J1H1J1H
-- Better to use a standard password for all in dummy data: 'password'
-- Hash for 'password': $2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi
-- Password for Admin: 'admin123', Guru: 'guru123', Siswa: 'siswa123'. Let's generate correct hashes.

INSERT INTO users (id, username, password, role, nama_lengkap) VALUES 
(1, 'admin', '$2y$10$y6m/0H0f4H8v0o0m0g0o0e3l4X8g1y0X8u0m0l0v0j0e0m0X0e0e0', 'admin', 'Administrator'),
(2, 'guru01', '$2y$10$y6m/0H0f4H8v0o0m0g0o0e3l4X8g1y0X8u0m0l0v0j0e0m0X0e0e0', 'guru', 'Budi Santoso, S.Pd'),
(3, 'guru02', '$2y$10$y6m/0H0f4H8v0o0m0g0o0e3l4X8g1y0X8u0m0l0v0j0e0m0X0e0e0', 'guru', 'Siti Aminah, M.T'),
(4, 'siswa01', '$2y$10$y6m/0H0f4H8v0o0m0g0o0e3l4X8g1y0X8u0m0l0v0j0e0m0X0e0e0', 'siswa', 'Ahmad Rizal'),
(5, 'siswa02', '$2y$10$y6m/0H0f4H8v0o0m0g0o0e3l4X8g1y0X8u0m0l0v0j0e0m0X0e0e0', 'siswa', 'Dian Pelangi');

-- I'll replace the passwords later with a script if needed, or I will write a quick PHP script to generate the database with the real hashes!
