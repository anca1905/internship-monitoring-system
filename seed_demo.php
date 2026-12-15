<?php
// Script untuk update data demo dengan lebih lengkap
$host = 'localhost'; $user = 'root'; $pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=db_monitoring_pkl;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Cek apakah siswa sudah ada
    $total_siswa = $pdo->query("SELECT COUNT(*) FROM siswa")->fetchColumn();
    if ($total_siswa >= 10) {
        echo "Demo data sudah ada. Skip insert siswa.\n";
    } else {
        // Ambil jurusan & kelas
        $jurusan = $pdo->query("SELECT * FROM jurusan")->fetchAll(PDO::FETCH_ASSOC);
        $kelas   = $pdo->query("SELECT * FROM kelas")->fetchAll(PDO::FETCH_ASSOC);
        
        if (empty($jurusan)) {
            // Insert jurusan
            $pdo->exec("INSERT INTO jurusan (kode_jurusan, nama_jurusan) VALUES ('TKN','Teknik Kapal Niaga'),('NKN','Nautika Kapal Niaga')");
            $jurusan = $pdo->query("SELECT * FROM jurusan")->fetchAll(PDO::FETCH_ASSOC);
        }
        if (empty($kelas)) {
            $pdo->prepare("INSERT INTO kelas (jurusan_id, nama_kelas) VALUES (?,?),(?,?)")->execute([$jurusan[0]['id'],'XI TKN 1',$jurusan[1]['id'],'XI NKN 1']);
            $kelas = $pdo->query("SELECT * FROM kelas")->fetchAll(PDO::FETCH_ASSOC);
        }
        echo "Jurusan & Kelas OK.\n";
    }

    // Insert sample logbook jika kosong
    $total_logbook = $pdo->query("SELECT COUNT(*) FROM logbook")->fetchColumn();
    if ($total_logbook == 0) {
        $siswa_list = $pdo->query("SELECT id FROM siswa LIMIT 4")->fetchAll(PDO::FETCH_ASSOC);
        $stmt = $pdo->prepare("INSERT INTO logbook (siswa_id, tanggal, jam_mulai, jam_selesai, kegiatan, hasil, kendala, solusi, status) VALUES (?,?,?,?,?,?,?,?,?)");
        
        $kegiatan_samples = [
            ["Melakukan pemeriksaan rutin mesin kapal dan mencatat hasil inspeksi", "Mesin dalam kondisi baik, tidak ditemukan kerusakan"],
            ["Membantu proses bongkar muat barang di dermaga pelabuhan", "Kegiatan bongkar muat selesai tepat waktu sebanyak 20 kontainer"],
            ["Mengikuti briefing keselamatan dan pengenalan prosedur kerja", "Memahami standar operasional keselamatan di atas kapal"],
            ["Belajar navigasi menggunakan kompas dan GPS kapal", "Mampu membaca peta navigasi dan menentukan arah perjalanan"],
            ["Melakukan pembersihan dan perawatan dek kapal", "Dek kapal bersih dan dalam kondisi terawat"],
        ];
        
        $tanggal_mulai = date('Y-m-d', strtotime('-30 days'));
        foreach ($siswa_list as $s) {
            for ($i = 0; $i < 5; $i++) {
                $tgl = date('Y-m-d', strtotime($tanggal_mulai . " +$i days"));
                $k_idx = $i % count($kegiatan_samples);
                $status = ($i < 2) ? 'disetujui' : (($i < 4) ? 'menunggu' : 'ditolak');
                $catatan_guru = ($status === 'ditolak') ? 'Deskripsi kegiatan kurang detail, mohon diperbaiki.' : null;
                $stmt->execute([$s['id'], $tgl, '08:00', '16:00', $kegiatan_samples[$k_idx][0], $kegiatan_samples[$k_idx][1], 'Kurang pengalaman di bidang ini', 'Meminta bimbingan dari pembimbing lapangan', $status]);
            }
        }
        echo "Logbook demo berhasil dibuat.\n";
    } else {
        echo "Logbook sudah ada ($total_logbook). Skip.\n";
    }

    // Insert absensi jika kosong
    $total_absensi = $pdo->query("SELECT COUNT(*) FROM absensi")->fetchColumn();
    if ($total_absensi == 0) {
        $siswa_list = $pdo->query("SELECT id FROM siswa LIMIT 4")->fetchAll(PDO::FETCH_ASSOC);
        $stmt = $pdo->prepare("INSERT INTO absensi (siswa_id, tanggal, jam_masuk, status) VALUES (?,?,?,?)");
        $tanggal_mulai = date('Y-m-d', strtotime('-30 days'));
        $status_pola = ['hadir','hadir','hadir','hadir','izin','hadir','hadir','hadir','sakit','hadir'];
        foreach ($siswa_list as $s) {
            for ($i = 0; $i < 10; $i++) {
                $tgl = date('Y-m-d', strtotime($tanggal_mulai . " +$i days"));
                $st = $status_pola[$i];
                $stmt->execute([$s['id'], $tgl, '08:' . str_pad(rand(0,15),2,'0',STR_PAD_LEFT), $st]);
            }
        }
        echo "Absensi demo berhasil dibuat.\n";
    } else {
        echo "Absensi sudah ada. Skip.\n";
    }

    echo "\nSetup data demo selesai!\n";
    echo "\n=== AKUN LOGIN ===\n";
    echo "Admin   : admin / admin123\n";
    echo "Guru 1  : guru01 / guru123\n";
    echo "Guru 2  : guru02 / guru123\n";
    echo "Siswa 1 : siswa01 / siswa123\n";
    echo "Siswa 2 : siswa02 / siswa123\n";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
