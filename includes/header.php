<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($base_url)) {
    if (function_exists('getBaseUrl')) {
        $base_url = getBaseUrl();
    } else {
        $docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? rtrim(str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'])), '/') : '';
        $appRoot = rtrim(str_replace('\\', '/', realpath(dirname(__DIR__))), '/');
        if ($docRoot && $appRoot && $docRoot === $appRoot) {
            $base_url = '';
        } elseif (isset($_SERVER['SCRIPT_NAME']) && strpos($_SERVER['SCRIPT_NAME'], '/rendi') === 0) {
            $base_url = '/rendi';
        } else {
            $base_url = '';
        }
    }
}
$role = $_SESSION['role'] ?? '';
$nama = $_SESSION['nama_lengkap'] ?? '';
$parts = explode(' ', $nama);
$initials = strtoupper(substr($parts[0],0,1) . (isset($parts[1]) ? substr($parts[1],0,1) : ''));
$current_page = basename($_SERVER['PHP_SELF']);
$current_dir  = basename(dirname($_SERVER['PHP_SELF']));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Monitoring PKL — SMK Pelayaran Niaga Bombana</title>
    <!-- Fonts -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
    
    <!-- Metronic Global Plugins & Theme Styles (from demo1) -->
    <link href="<?= $base_url ?>/assets/demo1/dist/assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
    <link href="<?= $base_url ?>/assets/demo1/dist/assets/css/style.bundle.css" rel="stylesheet" type="text/css" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        /* Small overrides for FontAwesome & Metronic */
        .menu-icon i { font-size: 1.15rem !important; color: #494b74; }
        .menu-link:hover .menu-icon i, .menu-item.here > .menu-link .menu-icon i, .menu-item.show > .menu-link .menu-icon i { color: #3699ff !important; }
        .aside-dark .menu .menu-item .menu-section { color: #565674; font-size: 0.82rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.3px; }
        
        /* Mobile & Responsive UX Enhancements */
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        
        @media (max-width: 991.98px) {
            .content { padding: 15px 12px !important; }
            #kt_toolbar { margin-bottom: 15px !important; }
            .aside-dark.drawer-on { z-index: 1005 !important; box-shadow: 0 0 50px rgba(0,0,0,0.4) !important; }
            .drawer-overlay { z-index: 1004 !important; }
            .card .card-header { padding: 1rem 1.25rem !important; }
            .card .card-body { padding: 1.25rem !important; }
            .modal-dialog { margin: 0.75rem !important; }
            .btn { min-height: 38px; display: inline-flex; align-items: center; justify-content: center; }
        }

        /* Modal Dialog Enhancements */
        .modal-dialog-centered {
            display: flex;
            align-items: center;
            min-height: calc(100% - 1.5rem);
        }
        .modal-content {
            border-radius: 0.65rem;
            border: none;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
        }

        /* Action buttons in tables */
        .table td .btn {
            white-space: nowrap;
        }

        /* Prevent text wrapping on important badges and dates */
        .nowrap {
            white-space: nowrap;
        }
    </style>
    <!-- DataTables -->
    <link href="<?= $base_url ?>/assets/demo1/dist/assets/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css" />
</head>
<body id="kt_body" class="header-fixed header-tablet-and-mobile-fixed toolbar-enabled toolbar-fixed aside-enabled aside-fixed" style="--kt-toolbar-height:55px;--kt-toolbar-height-tablet-and-mobile:55px">

<div class="d-flex flex-column flex-root">
    <div class="page d-flex flex-row flex-column-fluid">
        
        <!-- ASIDE (Sidebar) -->
        <div id="kt_aside" class="aside aside-dark aside-hoverable" data-kt-drawer="true" data-kt-drawer-name="aside" data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true" data-kt-drawer-width="{default:'260px', '300px': '270px'}" data-kt-drawer-direction="start" data-kt-drawer-toggle="#kt_aside_mobile_toggle">
            
            <!-- Brand -->
            <div class="aside-logo flex-column-auto px-6 py-4" id="kt_aside_logo">
                <a href="<?= $base_url ?>/<?= $role ?>/dashboard.php" class="d-flex align-items-center text-white text-decoration-none">
                    <i class="fas fa-anchor text-primary fs-2hx me-3"></i>
                    <span class="text-white fw-bolder fs-3">SIM-PKL</span>
                </a>
                
                <!-- Aside toggle desktop -->
                <div id="kt_aside_toggle" class="btn btn-icon w-auto px-0 btn-active-color-primary aside-toggle d-none d-lg-flex" data-kt-toggle="true" data-kt-toggle-state="active" data-kt-toggle-target="body" data-kt-toggle-name="aside-minimize">
                    <span class="svg-icon svg-icon-1 rotate-180">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path opacity="0.5" d="M14.2657 11.4343L18.45 7.25C18.8642 6.83579 18.8642 6.16421 18.45 5.75C18.0358 5.33579 17.3642 5.33579 16.95 5.75L11.4071 11.2929C11.0166 11.6834 11.0166 12.3166 11.4071 12.7071L16.95 18.25C17.3642 18.6642 18.0358 18.6642 18.45 18.25C18.8642 17.8358 18.8642 17.1642 18.45 16.75L14.2657 12.5657C13.9533 12.2533 13.9533 11.7467 14.2657 11.4343Z" fill="black"/>
                            <path d="M8.2657 11.4343L12.45 7.25C12.8642 6.83579 12.8642 6.16421 12.45 5.75C12.0358 5.33579 11.3642 5.33579 10.95 5.75L5.40712 11.2929C5.01659 11.6834 5.01659 12.3166 5.40712 12.7071L10.95 18.25C11.3642 18.6642 12.0358 18.6642 12.45 18.25C12.8642 17.8358 12.8642 17.1642 12.45 16.75L8.2657 12.5657C7.95328 12.2533 7.95328 11.7467 8.2657 11.4343Z" fill="black"/>
                        </svg>
                    </span>
                </div>

                <!-- Close button for mobile drawer -->
                <div class="d-lg-none ms-auto">
                    <button type="button" class="btn btn-icon btn-sm btn-active-color-primary" id="kt_aside_mobile_close">
                        <i class="fas fa-times text-gray-500 fs-2"></i>
                    </button>
                </div>
            </div>

            <!-- Menu -->
            <div class="aside-menu flex-column-fluid">
                <div class="hover-scroll-overlay-y my-3 my-lg-5 px-3" id="kt_aside_menu_wrapper" data-kt-scroll="true" data-kt-scroll-activate="{default: false, lg: true}" data-kt-scroll-height="auto" data-kt-scroll-dependencies="#kt_aside_logo, #kt_aside_footer" data-kt-scroll-wrappers="#kt_aside_menu" data-kt-scroll-offset="0">
                    <div class="menu menu-column menu-title-gray-800 menu-state-title-primary menu-state-icon-primary menu-state-bullet-primary menu-arrow-gray-500" id="#kt_aside_menu" data-kt-menu="true">
                        
                        <?php if ($role === 'admin'): ?>
                            <div class="menu-item <?= $current_page==='dashboard.php' ? 'here show' : '' ?>">
                                <a class="menu-link" href="<?= $base_url ?>/admin/dashboard.php">
                                    <span class="menu-icon"><i class="fas fa-home"></i></span><span class="menu-title">Dashboard</span>
                                </a>
                            </div>
                            
                            <div class="menu-item"><div class="menu-content pb-2"><span class="menu-section">Data Master</span></div></div>
                            <div class="menu-item <?= $current_dir==='siswa' ? 'here show' : '' ?>"><a class="menu-link" href="<?= $base_url ?>/admin/siswa/index.php"><span class="menu-icon"><i class="fas fa-user-graduate"></i></span><span class="menu-title">Data Siswa</span></a></div>
                            <div class="menu-item <?= $current_dir==='guru' ? 'here show' : '' ?>"><a class="menu-link" href="<?= $base_url ?>/admin/guru/index.php"><span class="menu-icon"><i class="fas fa-chalkboard-teacher"></i></span><span class="menu-title">Guru Pembimbing</span></a></div>
                            <div class="menu-item <?= $current_dir==='jurusan' ? 'here show' : '' ?>"><a class="menu-link" href="<?= $base_url ?>/admin/jurusan/index.php"><span class="menu-icon"><i class="fas fa-book"></i></span><span class="menu-title">Data Jurusan</span></a></div>
                            <div class="menu-item <?= $current_dir==='kelas' ? 'here show' : '' ?>"><a class="menu-link" href="<?= $base_url ?>/admin/kelas/index.php"><span class="menu-icon"><i class="fas fa-users"></i></span><span class="menu-title">Data Kelas</span></a></div>
                            <div class="menu-item <?= $current_dir==='tempat-pkl' ? 'here show' : '' ?>"><a class="menu-link" href="<?= $base_url ?>/admin/tempat-pkl/index.php"><span class="menu-icon"><i class="fas fa-building"></i></span><span class="menu-title">Tempat PKL</span></a></div>
                            <div class="menu-item <?= $current_dir==='periode' ? 'here show' : '' ?>"><a class="menu-link" href="<?= $base_url ?>/admin/periode/index.php"><span class="menu-icon"><i class="fas fa-calendar-alt"></i></span><span class="menu-title">Periode PKL</span></a></div>
                            
                            <div class="menu-item mt-3"><div class="menu-content pb-2"><span class="menu-section">Kegiatan PKL</span></div></div>
                            <div class="menu-item <?= $current_dir==='kelompok' ? 'here show' : '' ?>"><a class="menu-link" href="<?= $base_url ?>/admin/kelompok/index.php"><span class="menu-icon"><i class="fas fa-users-cog"></i></span><span class="menu-title">Kelompok PKL</span></a></div>
                            <div class="menu-item <?= $current_dir==='penempatan' ? 'here show' : '' ?>"><a class="menu-link" href="<?= $base_url ?>/admin/penempatan/index.php"><span class="menu-icon"><i class="fas fa-map-pin"></i></span><span class="menu-title">Penempatan PKL</span></a></div>
                            
                            <div class="menu-item mt-3"><div class="menu-content pb-2"><span class="menu-section">Laporan</span></div></div>
                            <div class="menu-item <?= $current_dir==='laporan' ? 'here show' : '' ?>"><a class="menu-link" href="<?= $base_url ?>/admin/laporan/index.php"><span class="menu-icon"><i class="fas fa-print"></i></span><span class="menu-title">Laporan PKL</span></a></div>

                        <?php elseif ($role === 'guru'): ?>
                            <div class="menu-item <?= $current_page==='dashboard.php' ? 'here show' : '' ?>"><a class="menu-link" href="<?= $base_url ?>/guru/dashboard.php"><span class="menu-icon"><i class="fas fa-home"></i></span><span class="menu-title">Dashboard</span></a></div>
                            
                            <div class="menu-item"><div class="menu-content pb-2"><span class="menu-section">Monitoring</span></div></div>
                            <div class="menu-item <?= $current_dir==='siswa' ? 'here show' : '' ?>"><a class="menu-link" href="<?= $base_url ?>/guru/siswa/index.php"><span class="menu-icon"><i class="fas fa-users"></i></span><span class="menu-title">Siswa Bimbingan</span></a></div>
                            <div class="menu-item <?= $current_dir==='monitoring' ? 'here show' : '' ?>"><a class="menu-link" href="<?= $base_url ?>/guru/monitoring/index.php"><span class="menu-icon"><i class="fas fa-chart-line"></i></span><span class="menu-title">Progress PKL</span></a></div>
                            <div class="menu-item <?= $current_dir==='logbook' ? 'here show' : '' ?>"><a class="menu-link" href="<?= $base_url ?>/guru/logbook/index.php"><span class="menu-icon"><i class="fas fa-book-open"></i></span><span class="menu-title">Validasi Logbook</span></a></div>
                            <div class="menu-item <?= $current_dir==='absensi' ? 'here show' : '' ?>"><a class="menu-link" href="<?= $base_url ?>/guru/absensi/index.php"><span class="menu-icon"><i class="fas fa-calendar-check"></i></span><span class="menu-title">Rekap Absensi</span></a></div>
                            <div class="menu-item <?= $current_dir==='penilaian' ? 'here show' : '' ?>"><a class="menu-link" href="<?= $base_url ?>/guru/penilaian/index.php"><span class="menu-icon"><i class="fas fa-star"></i></span><span class="menu-title">Penilaian PKL</span></a></div>
                            
                            <div class="menu-item mt-3"><div class="menu-content pb-2"><span class="menu-section">Laporan</span></div></div>
                            <div class="menu-item <?= $current_dir==='laporan' ? 'here show' : '' ?>"><a class="menu-link" href="<?= $base_url ?>/guru/laporan/index.php"><span class="menu-icon"><i class="fas fa-print"></i></span><span class="menu-title">Cetak Laporan</span></a></div>
                            
                        <?php elseif ($role === 'siswa'): ?>
                            <div class="menu-item <?= $current_page==='dashboard.php' ? 'here show' : '' ?>"><a class="menu-link" href="<?= $base_url ?>/siswa/dashboard.php"><span class="menu-icon"><i class="fas fa-home"></i></span><span class="menu-title">Dashboard</span></a></div>
                            
                            <div class="menu-item"><div class="menu-content pb-2"><span class="menu-section">Menu Saya</span></div></div>
                            <div class="menu-item <?= $current_dir==='profil' ? 'here show' : '' ?>"><a class="menu-link" href="<?= $base_url ?>/siswa/profil/index.php"><span class="menu-icon"><i class="fas fa-user"></i></span><span class="menu-title">Profil Saya</span></a></div>
                            <div class="menu-item <?= $current_dir==='logbook' ? 'here show' : '' ?>"><a class="menu-link" href="<?= $base_url ?>/siswa/logbook/index.php"><span class="menu-icon"><i class="fas fa-book"></i></span><span class="menu-title">Logbook Harian</span></a></div>
                            <div class="menu-item <?= $current_dir==='absensi' ? 'here show' : '' ?>"><a class="menu-link" href="<?= $base_url ?>/siswa/absensi/index.php"><span class="menu-icon"><i class="fas fa-calendar-check"></i></span><span class="menu-title">Absensi</span></a></div>
                            <div class="menu-item <?= $current_dir==='dokumentasi' ? 'here show' : '' ?>"><a class="menu-link" href="<?= $base_url ?>/siswa/dokumentasi/index.php"><span class="menu-icon"><i class="fas fa-camera"></i></span><span class="menu-title">Dokumentasi</span></a></div>
                            
                            <div class="menu-item mt-3"><div class="menu-content pb-2"><span class="menu-section">Laporan</span></div></div>
                            <div class="menu-item <?= $current_dir==='laporan' ? 'here show' : '' ?>"><a class="menu-link" href="<?= $base_url ?>/siswa/laporan/index.php"><span class="menu-icon"><i class="fas fa-file-alt"></i></span><span class="menu-title">Ringkasan PKL</span></a></div>
                        <?php endif; ?>
                        
                    </div>
                </div>
            </div>
            
        </div>
        <!-- END ASIDE -->

        <!-- WRAPPER -->
        <div class="wrapper d-flex flex-column flex-row-fluid" id="kt_wrapper">
            <!-- HEADER -->
            <div id="kt_header" class="header align-items-stretch">
                <div class="container-fluid d-flex align-items-stretch justify-content-between">
                    
                    <!-- Mobile toggle -->
                    <div class="d-flex align-items-center d-lg-none ms-n3 me-1" title="Buka menu navigasi">
                        <button type="button" class="btn btn-icon btn-active-light-primary w-35px h-35px" id="kt_aside_mobile_toggle">
                            <i class="fas fa-bars fs-2"></i>
                        </button>
                    </div>

                    <!-- Mobile logo -->
                    <div class="d-flex align-items-center flex-grow-1 flex-lg-grow-0 d-lg-none">
                        <a href="<?= $base_url ?>/<?= $role ?>/dashboard.php" class="d-flex align-items-center text-dark text-decoration-none">
                            <i class="fas fa-anchor text-primary fs-2 me-2"></i>
                            <span class="fw-bolder fs-4 text-dark">SIM-PKL</span>
                        </a>
                    </div>
                    
                    <div class="d-flex align-items-stretch justify-content-between flex-lg-grow-1">
                        <!-- Navbar Title (Desktop only) -->
                        <div class="d-flex align-items-center d-none d-lg-flex" id="kt_header_nav">
                            <h3 class="text-dark fw-bolder my-1 fs-4">Sistem Informasi Monitoring PKL — SMK Pelayaran Niaga Bombana</h3>
                        </div>

                        <!-- User Toolbar -->
                        <div class="d-flex align-items-stretch flex-shrink-0 ms-auto">
                            <div class="d-flex align-items-center ms-1 ms-lg-3" id="kt_header_user_menu_toggle">
                                <div class="cursor-pointer symbol symbol-35px symbol-md-40px" data-bs-toggle="dropdown" aria-expanded="false">
                                    <div class="symbol-label bg-light-primary text-primary fw-bolder"><?= $initials ?></div>
                                </div>
                                <div class="dropdown-menu dropdown-menu-end shadow-sm border-0 py-3 w-250px" style="z-index: 1050;">
                                    <div class="px-4 py-2 border-bottom">
                                        <div class="fw-bolder fs-6 text-dark text-truncate"><?= htmlspecialchars($nama) ?></div>
                                        <span class="badge badge-light-primary fs-8 text-uppercase mt-1"><?= htmlspecialchars($role) ?></span>
                                    </div>
                                    <?php if ($role === 'siswa'): ?>
                                    <div class="py-1">
                                        <a href="<?= $base_url ?>/siswa/profil/index.php" class="dropdown-item py-2 px-4 fs-7 text-gray-700">
                                            <i class="fas fa-user-circle me-2 text-primary"></i> Profil Saya
                                        </a>
                                    </div>
                                    <?php endif; ?>
                                    <div class="py-1 border-top">
                                        <a href="<?= $base_url ?>/logout.php" class="dropdown-item py-2 px-4 fs-7 text-danger">
                                            <i class="fas fa-sign-out-alt me-2 text-danger"></i> Keluar
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CONTENT -->
            <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
                
                <!-- Toolbar/Breadcrumbs -->
                <div class="toolbar py-3" id="kt_toolbar">
                    <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack flex-wrap gap-2">
                        <div class="page-title d-flex align-items-center flex-wrap me-3">
                            <h1 class="d-flex align-items-center text-dark fw-bolder fs-4 my-1"><?= ucfirst($current_dir) ?></h1>
                            <span class="h-20px border-gray-300 border-start mx-3 d-none d-sm-inline"></span>
                            <ul class="breadcrumb breadcrumb-separatorless fw-bold fs-7 my-1">
                                <li class="breadcrumb-item text-muted"><a href="<?= $base_url ?>/<?= $role ?>/dashboard.php" class="text-muted text-hover-primary">Home</a></li>
                                <li class="breadcrumb-item"><span class="bullet bg-gray-300 w-5px h-2px"></span></li>
                                <li class="breadcrumb-item text-dark"><?= ucfirst($current_dir) ?></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- MAIN CONTENT CONTAINER -->
                <div class="post d-flex flex-column-fluid" id="kt_post">
                    <div id="kt_content_container" class="container-fluid">
