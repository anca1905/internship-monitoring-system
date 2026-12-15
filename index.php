<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
$dashboardUrl = 'login.php';
if ($isLoggedIn) {
    if ($_SESSION['role'] === 'admin') $dashboardUrl = 'admin/dashboard.php';
    elseif ($_SESSION['role'] === 'guru') $dashboardUrl = 'guru/dashboard.php';
    else $dashboardUrl = 'siswa/dashboard.php';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMK Pelayaran Niaga Bombana - Profil Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f9f9f9; color: #3f4254; overflow-x: hidden; }
        
        /* Navbar */
        .navbar { background: #ffffff; box-shadow: 0 4px 20px rgba(0,0,0,0.05); padding: 12px 0; }
        .navbar-brand { font-weight: 700; font-size: 1.15rem; color: #181c32; display: flex; align-items: center; gap: 10px; }
        .nav-link { font-weight: 500; font-size: 0.95rem; color: #7e8299; margin: 0 8px; transition: color 0.3s; }
        .nav-link:hover { color: #3699ff; }
        .btn-portal { background: #e1f0ff; color: #3699ff; font-weight: 600; padding: 9px 20px; border-radius: 0.42rem; transition: 0.3s; display: inline-flex; align-items: center; justify-content: center; }
        .btn-portal:hover { background: #3699ff; color: #fff; }
        
        @media (max-width: 991.98px) {
            .navbar-collapse {
                background: #ffffff;
                padding: 20px;
                border-radius: 12px;
                margin-top: 12px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            }
            .navbar-nav .nav-link {
                padding: 10px 0;
                border-bottom: 1px solid #f1f1f4;
            }
        }

        /* Hero Section */
        .hero { position: relative; padding: 130px 0 90px; background: url('https://images.unsplash.com/photo-1541339907198-e08756dedf3f?q=80&w=1470&auto=format&fit=crop') center/cover no-repeat; color: white; }
        .hero::before { content: ''; position: absolute; inset: 0; background: linear-gradient(90deg, rgba(24,28,50,0.95) 0%, rgba(24,28,50,0.75) 100%); }
        .hero .container { position: relative; z-index: 2; }
        .hero-title { font-weight: 800; font-size: clamp(1.85rem, 4.5vw, 3rem); line-height: 1.25; margin-bottom: 18px; }
        .hero-title span { color: #3699ff; }
        .hero-text { font-size: 1rem; margin-bottom: 35px; max-width: 650px; line-height: 1.6; color: #e4e6ef; }
        
        @media (max-width: 991.98px) {
            .hero { padding: 95px 0 60px; }
            #profil { margin-top: 20px !important; padding: 40px 0 !important; }
        }

        /* Information Cards */
        .info-card { background: white; padding: 30px 25px; border-radius: 0.6rem; box-shadow: 0px 4px 20px 0px rgba(76, 87, 125, 0.05); text-align: center; height: 100%; transition: 0.3s; }
        .info-card:hover { transform: translateY(-4px); }
        .info-icon { font-size: 2.3rem; color: #3699ff; margin-bottom: 18px; }
        .info-title { font-weight: 700; font-size: 1.15rem; color: #181c32; margin-bottom: 12px; }
        .info-desc { color: #7e8299; font-size: 0.9rem; line-height: 1.6; margin-bottom: 0; }

        /* Jurusan Section */
        .jurusan-section { background: white; padding: 70px 0; }
        .section-title { font-weight: 800; font-size: clamp(1.5rem, 3.5vw, 2.2rem); color: #181c32; margin-bottom: 12px; text-align: center; }
        .section-subtitle { text-align: center; color: #7e8299; margin-bottom: 45px; font-size: 0.95rem; }
        
        .jurusan-card { display: flex; align-items: center; background: #f8f9fc; border-radius: 0.6rem; padding: 25px; gap: 20px; margin-bottom: 25px; border: 1px solid #ebedf3; }
        .jurusan-icon { width: 65px; height: 65px; background: white; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.8rem; color: #1bc5bd; box-shadow: 0 4px 15px rgba(0,0,0,0.04); flex-shrink: 0; }
        .jurusan-title { font-weight: 700; font-size: 1.2rem; color: #181c32; margin-bottom: 6px; }
        .jurusan-desc { color: #7e8299; font-size: 0.9rem; margin: 0; line-height: 1.6; }

        @media (max-width: 575.98px) {
            .jurusan-card { flex-direction: column; text-align: center; padding: 20px 15px; }
            .jurusan-icon { margin-bottom: 10px; }
        }

        /* Footer */
        .footer { background: #181c32; color: #b5b5c3; padding: 50px 0 20px; }
        .footer h5 { color: white; font-weight: 700; margin-bottom: 18px; }
        .footer-bottom { border-top: 1px solid rgba(255,255,255,0.08); margin-top: 40px; padding-top: 20px; text-align: center; font-size: 0.85rem; }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-anchor" style="color:#3699ff; font-size:1.4rem;"></i>
                <span>SMK Pelayaran Niaga</span>
            </a>
            <button class="navbar-toggler border-0 shadow-none px-2 py-1" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="fas fa-bars fs-3 text-dark"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link" href="#">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#profil">Profil Sekolah</a></li>
                    <li class="nav-item"><a class="nav-link" href="#jurusan">Program Keahlian</a></li>
                    <li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>
                </ul>
                <div class="d-flex mt-3 mt-lg-0">
                    <a href="<?= $dashboardUrl ?>" class="btn btn-portal w-100">
                        <i class="fas <?= $isLoggedIn ? 'fa-home' : 'fa-sign-in-alt' ?> me-2"></i>
                        <?= $isLoggedIn ? 'Buka Dashboard' : 'Portal SIM-PKL' ?>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="hero-title">Mencetak Taruna-Taruni <span>Unggul</span> di Bidang Kemaritiman</h1>
                    <p class="hero-text">
                        SMK Pelayaran Niaga Bombana adalah institusi pendidikan kejuruan yang berdedikasi tinggi dalam menghasilkan sumber daya manusia profesional, disiplin, dan siap bersaing di industri maritim nasional maupun internasional.
                    </p>
                    <div class="d-flex flex-column flex-sm-row gap-3">
                        <a href="#profil" class="btn btn-primary px-4 py-3 fw-bold">
                            <i class="fas fa-info-circle me-2"></i> Tentang Sekolah
                        </a>
                        <a href="<?= $dashboardUrl ?>" class="btn btn-light-primary px-4 py-3 fw-bold" style="background: rgba(255,255,255,0.12); color: white; border: 1px solid rgba(255,255,255,0.25);">
                            <i class="fas <?= $isLoggedIn ? 'fa-home' : 'fa-sign-in-alt' ?> me-2"></i> Sistem PKL
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Profile Information Section -->
    <section id="profil" style="padding: 70px 0; margin-top: -50px; position: relative; z-index: 10;">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="info-card">
                        <i class="fas fa-book-reader info-icon"></i>
                        <h3 class="info-title">Visi & Misi</h3>
                        <p class="info-desc">Menjadi lembaga pendidikan vokasi pelayaran terdepan yang menghasilkan lulusan berkarakter, disiplin, dan memiliki kompetensi standar internasional (IMO).</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="info-card">
                        <i class="fas fa-ship info-icon text-success"></i>
                        <h3 class="info-title">Fasilitas Praktek</h3>
                        <p class="info-desc">Dilengkapi laboratorium navigasi, simulator kapal (Bridge Simulator), bengkel mesin kapal, dan peralatan keselamatan standar kemaritiman.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-12">
                    <div class="info-card">
                        <i class="fas fa-handshake info-icon text-warning"></i>
                        <h3 class="info-title">Kerjasama Industri</h3>
                        <p class="info-desc">Menjalin kerjasama erat dengan berbagai perusahaan pelayaran niaga untuk menjamin penempatan Praktik Kerja Lapangan (PKL) yang berkualitas.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Jurusan Section -->
    <section id="jurusan" class="jurusan-section">
        <div class="container">
            <h2 class="section-title">Program Keahlian</h2>
            <p class="section-subtitle">Dua program kejuruan unggulan yang disiapkan untuk mencetak perwira kapal niaga profesional.</p>
            
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="jurusan-card">
                        <div class="jurusan-icon text-primary"><i class="fas fa-compass"></i></div>
                        <div>
                            <h3 class="jurusan-title">Nautika Kapal Niaga (NKN)</h3>
                            <p class="jurusan-desc">Mempelajari ilmu navigasi, olah gerak kapal, penanganan muatan, hukum maritim, dan prosedur keselamatan. Lulusan dipersiapkan menjadi Perwira Dek (Deck Officer) di kapal niaga.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="jurusan-card">
                        <div class="jurusan-icon text-info"><i class="fas fa-cogs"></i></div>
                        <div>
                            <h3 class="jurusan-title">Teknik Kapal Niaga (TKN)</h3>
                            <p class="jurusan-desc">Fokus pada operasional, perawatan, dan perbaikan mesin induk kapal, mesin bantu, sistem kelistrikan, dan perpipaan. Lulusan disiapkan menjadi Perwira Mesin (Engineer).</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="kontak" class="footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-5">
                    <h5 class="mb-3"><i class="fas fa-anchor text-primary me-2"></i> SMK Pelayaran Niaga</h5>
                    <p class="text-gray-400" style="font-size:0.9rem; line-height:1.6;">Membangun karakter maritim sejati melalui pendidikan vokasi yang disiplin, tangguh, dan profesional. Jalesveva Jayamahe!</p>
                </div>
                <div class="col-lg-4 offset-lg-1">
                    <h5>Informasi Kontak</h5>
                    <ul class="list-unstyled d-flex flex-column gap-3 mt-3 fs-7">
                        <li class="d-flex align-items-start gap-2 text-gray-400">
                            <i class="fas fa-map-marker-alt mt-1 text-primary"></i>
                            <span>Desa Batuputih, Kec. Poleang Selatan,<br>Kabupaten Bombana, Sulawesi Tenggara</span>
                        </li>
                        <li class="d-flex align-items-center gap-2 text-gray-400">
                            <i class="fas fa-envelope text-primary"></i>
                            <span>info@smkpelayaranbombana.sch.id</span>
                        </li>
                    </ul>
                </div>
                <div class="col-lg-2">
                    <h5>Internal</h5>
                    <ul class="list-unstyled mt-3 fs-7">
                        <li><a href="<?= $dashboardUrl ?>" class="text-decoration-none text-gray-400 hover-primary"><i class="fas fa-sign-in-alt me-2 text-primary"></i> Login SIM-PKL</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p class="mb-0 text-gray-500">&copy; <?= date('Y') ?> SMK Pelayaran Niaga Bombana. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
