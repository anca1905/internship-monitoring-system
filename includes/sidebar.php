<div class="sidebar">
    <div class="brand">
        <h6>SMK PELAYARAN NIAGA BOMBANA</h6>
        <p>Sistem Monitoring PKL</p>
    </div>
    
    <ul class="sidebar-menu">
        <?php 
        $role = $_SESSION['role'] ?? ''; 
        $current_page = basename($_SERVER['PHP_SELF']);
        $current_dir = basename(dirname($_SERVER['PHP_SELF']));
        ?>
        
        <?php if ($role == 'admin'): ?>
            <li>
                <a href="<?= $base_url ?>/admin/dashboard.php" class="<?= $current_page == 'dashboard.php' && $current_dir == 'admin' ? 'active' : '' ?>">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
            </li>
            <li class="nav-header">DATA MASTER</li>
            <li>
                <a href="<?= $base_url ?>/admin/siswa/index.php" class="<?= $current_dir == 'siswa' ? 'active' : '' ?>">
                    <i class="fas fa-user-graduate"></i> Data Siswa
                </a>
            </li>
            <li>
                <a href="<?= $base_url ?>/admin/guru/index.php" class="<?= $current_dir == 'guru' ? 'active' : '' ?>">
                    <i class="fas fa-chalkboard-teacher"></i> Guru Pembimbing
                </a>
            </li>
            <li>
                <a href="<?= $base_url ?>/admin/jurusan/index.php" class="<?= $current_dir == 'jurusan' ? 'active' : '' ?>">
                    <i class="fas fa-book"></i> Data Jurusan
                </a>
            </li>
            <li>
                <a href="<?= $base_url ?>/admin/kelas/index.php" class="<?= $current_dir == 'kelas' ? 'active' : '' ?>">
                    <i class="fas fa-chalkboard"></i> Data Kelas
                </a>
            </li>
            <li>
                <a href="<?= $base_url ?>/admin/tempat-pkl/index.php" class="<?= $current_dir == 'tempat-pkl' ? 'active' : '' ?>">
                    <i class="fas fa-building"></i> Tempat PKL
                </a>
            </li>
            <li>
                <a href="<?= $base_url ?>/admin/periode/index.php" class="<?= $current_dir == 'periode' ? 'active' : '' ?>">
                    <i class="fas fa-calendar-alt"></i> Periode PKL
                </a>
            </li>
            
            <li class="nav-header">KEGIATAN PKL</li>
            <li>
                <a href="<?= $base_url ?>/admin/kelompok/index.php" class="<?= $current_dir == 'kelompok' ? 'active' : '' ?>">
                    <i class="fas fa-users"></i> Kelompok PKL
                </a>
            </li>
            <li>
                <a href="<?= $base_url ?>/admin/penempatan/index.php" class="<?= $current_dir == 'penempatan' ? 'active' : '' ?>">
                    <i class="fas fa-map-marker-alt"></i> Penempatan PKL
                </a>
            </li>

            <li class="nav-header">LAPORAN</li>
            <li>
                <a href="<?= $base_url ?>/admin/laporan/index.php" class="<?= $current_dir == 'laporan' ? 'active' : '' ?>">
                    <i class="fas fa-print"></i> Laporan PKL
                </a>
            </li>

        <?php elseif ($role == 'guru'): ?>
            <li>
                <a href="<?= $base_url ?>/guru/dashboard.php" class="<?= $current_page == 'dashboard.php' && $current_dir == 'guru' ? 'active' : '' ?>">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
            </li>
            <li class="nav-header">MONITORING</li>
            <li>
                <a href="<?= $base_url ?>/guru/siswa/index.php" class="<?= $current_dir == 'siswa' ? 'active' : '' ?>">
                    <i class="fas fa-users"></i> Siswa Bimbingan
                </a>
            </li>
            <li>
                <a href="<?= $base_url ?>/guru/monitoring/index.php" class="<?= $current_dir == 'monitoring' ? 'active' : '' ?>">
                    <i class="fas fa-chart-line"></i> Monitoring Progress
                </a>
            </li>
            <li>
                <a href="<?= $base_url ?>/guru/logbook/index.php" class="<?= $current_dir == 'logbook' ? 'active' : '' ?>">
                    <i class="fas fa-book-open"></i> Validasi Logbook
                </a>
            </li>
            <li>
                <a href="<?= $base_url ?>/guru/absensi/index.php" class="<?= $current_dir == 'absensi' ? 'active' : '' ?>">
                    <i class="fas fa-calendar-check"></i> Rekap Absensi
                </a>
            </li>
            <li>
                <a href="<?= $base_url ?>/guru/penilaian/index.php" class="<?= $current_dir == 'penilaian' ? 'active' : '' ?>">
                    <i class="fas fa-star"></i> Penilaian PKL
                </a>
            </li>

            <li class="nav-header">LAPORAN</li>
            <li>
                <a href="<?= $base_url ?>/guru/laporan/index.php" class="<?= $current_dir == 'laporan' ? 'active' : '' ?>">
                    <i class="fas fa-print"></i> Laporan PKL
                </a>
            </li>

        <?php elseif ($role == 'siswa'): ?>
            <li>
                <a href="<?= $base_url ?>/siswa/dashboard.php" class="<?= $current_page == 'dashboard.php' && $current_dir == 'siswa' ? 'active' : '' ?>">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
            </li>
            <li class="nav-header">MENU SISWA</li>
            <li>
                <a href="<?= $base_url ?>/siswa/profil/index.php" class="<?= $current_dir == 'profil' ? 'active' : '' ?>">
                    <i class="fas fa-user"></i> Profil Saya
                </a>
            </li>
            <li>
                <a href="<?= $base_url ?>/siswa/logbook/index.php" class="<?= $current_dir == 'logbook' ? 'active' : '' ?>">
                    <i class="fas fa-book"></i> Logbook Harian
                </a>
            </li>
            <li>
                <a href="<?= $base_url ?>/siswa/absensi/index.php" class="<?= $current_dir == 'absensi' ? 'active' : '' ?>">
                    <i class="fas fa-calendar-check"></i> Absensi
                </a>
            </li>
            <li>
                <a href="<?= $base_url ?>/siswa/dokumentasi/index.php" class="<?= $current_dir == 'dokumentasi' ? 'active' : '' ?>">
                    <i class="fas fa-camera"></i> Dokumentasi
                </a>
            </li>
            <li class="nav-header">LAPORAN</li>
            <li>
                <a href="<?= $base_url ?>/siswa/laporan/index.php" class="<?= $current_dir == 'laporan' ? 'active' : '' ?>">
                    <i class="fas fa-file-alt"></i> Ringkasan PKL
                </a>
            </li>
        <?php endif; ?>
    </ul>
</div>
