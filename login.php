<?php
session_start();
require_once 'config/database.php';

if (isset($_SESSION['user_id'])) {
    $map = ['admin'=>'admin','guru'=>'guru','siswa'=>'siswa'];
    header("Location: " . ($map[$_SESSION['role']] ?? 'login') . "/dashboard.php");
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($username && $password) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']      = $user['id'];
            $_SESSION['username']     = $user['username'];
            $_SESSION['role']         = $user['role'];
            $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
            if ($user['role'] === 'guru') {
                $g = $pdo->prepare("SELECT id FROM guru WHERE user_id = ?");
                $g->execute([$user['id']]);
                $gr = $g->fetch();
                if ($gr) $_SESSION['guru_id'] = $gr['id'];
            } elseif ($user['role'] === 'siswa') {
                $s = $pdo->prepare("SELECT id FROM siswa WHERE user_id = ?");
                $s->execute([$user['id']]);
                $sr = $s->fetch();
                if ($sr) $_SESSION['siswa_id'] = $sr['id'];
            }
            $map = ['admin' => 'admin', 'guru' => 'guru', 'siswa' => 'siswa'];
            header("Location: " . ($map[$user['role']] ?? 'login') . "/dashboard.php"); 
            exit;
        } else {
            $error = 'Username atau password salah. Silakan periksa kembali.';
        }
    } else {
        $error = 'Username dan password tidak boleh kosong.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Monitoring PKL SMK Pelayaran Niaga Bombana</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #071437 0%, #173b75 50%, #0d2757 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 15px;
            margin: 0;
        }
        .login-card {
            border-radius: 16px;
            overflow: hidden;
            background: #ffffff;
            box-shadow: 0 15px 50px rgba(0,0,0,0.25);
            width: 100%;
            max-width: 920px;
        }
        .form-control {
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 0.95rem;
            border-color: #e4e6ef;
        }
        .form-control:focus {
            border-color: #3699ff;
            box-shadow: none;
        }
        .input-group-text {
            border-color: #e4e6ef;
            background: #f9fafb;
            color: #7e8299;
        }
        .demo-box {
            margin-top: 24px;
            padding: 14px;
            background: #f8f9fc;
            border-radius: 10px;
            border: 1px dashed #d1d5db;
        }
        @media (max-width: 767.98px) {
            body { padding: 12px; }
            .login-card { border-radius: 14px; }
            .login-card .right-panel { padding: 30px 20px !important; }
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="row g-0">

        <!-- LEFT PANEL (Brand & Info) -->
        <div class="col-md-5 d-none d-md-flex flex-column justify-content-between p-5 text-white"
             style="background: linear-gradient(160deg, #1b84ff 0%, #056ee9 60%, #0747a6 100%);">
            <div>
                <div class="d-inline-flex align-items-center justify-content-center bg-white bg-opacity-20 rounded-3 p-3 mb-4 text-white fs-3">
                    <i class="fas fa-anchor"></i>
                </div>
                <h3 class="fw-bolder fs-2 mb-3 lh-sm">
                    Sistem Informasi<br>Monitoring PKL
                </h3>
                <p class="text-white text-opacity-75 fs-7 lh-base">
                    Kelola dan pantau kegiatan Praktik Kerja Lapangan siswa SMK Pelayaran Niaga Bombana secara terstruktur, digital, dan transparan.
                </p>
            </div>
            <div class="border-top border-white border-opacity-20 pt-3">
                <p class="text-white text-opacity-75 fs-8 mb-0">
                    <i class="fas fa-map-marker-alt me-1"></i>
                    Desa Batuputih, Kec. Poleang Selatan,<br>Kab. Bombana, Sulawesi Tenggara
                </p>
            </div>
        </div>

        <!-- RIGHT PANEL (Form) -->
        <div class="col-md-7 right-panel p-4 p-md-5 d-flex align-items-center justify-content-center">
            <div class="w-100" style="max-width: 360px;">
                
                <!-- Logo mobile only -->
                <div class="text-center d-md-none mb-4">
                    <div class="d-inline-flex align-items-center justify-content-center bg-primary text-white rounded-3 p-3 fs-3 mb-2">
                        <i class="fas fa-anchor"></i>
                    </div>
                    <h5 class="fw-bolder text-dark mb-0">SIM-PKL Bombana</h5>
                </div>

                <h4 class="fw-bolder text-dark mb-1">Selamat Datang</h4>
                <p class="text-muted fs-7 mb-4">Masuk ke akun Anda untuk melanjutkan</p>

                <?php if ($error): ?>
                    <div class="alert alert-danger d-flex align-items-center py-2 px-3 mb-4 rounded-3 fs-7">
                        <i class="fas fa-exclamation-circle me-2 fs-5"></i>
                        <div><?= htmlspecialchars($error) ?></div>
                    </div>
                <?php endif; ?>

                <form method="post">
                    <div class="mb-3">
                        <label class="form-label fw-bold fs-7 text-dark">Username</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                            <input type="text" name="username" class="form-control"
                                   placeholder="Masukkan username" required autofocus
                                   value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold fs-7 text-dark">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            <input type="password" name="password" id="passInput" class="form-control"
                                   placeholder="Masukkan password" required>
                            <button class="input-group-text" type="button" onclick="togglePass()" style="cursor:pointer;" id="togglePassBtn">
                                <i class="fas fa-eye" id="passIcon"></i>
                            </button>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-3 fw-bold fs-7">
                        <i class="fas fa-sign-in-alt me-2"></i> Masuk ke Sistem
                    </button>
                </form>

                <!-- Demo accounts hint -->
                <div class="demo-box">
                    <p class="fs-8 fw-bold text-uppercase text-muted mb-2 ls-1">Akun Percobaan (Demo)</p>
                    <div class="row g-2 fs-8">
                        <div class="col-4">
                            <span class="text-dark fw-bold">Admin</span><br>
                            <code class="text-primary">admin</code>
                        </div>
                        <div class="col-4">
                            <span class="text-dark fw-bold">Guru</span><br>
                            <code class="text-primary">guru01</code>
                        </div>
                        <div class="col-4">
                            <span class="text-dark fw-bold">Siswa</span><br>
                            <code class="text-primary">siswa01</code>
                        </div>
                    </div>
                    <div class="fs-8 text-muted mt-2 border-top pt-2">
                        Password: <code>admin123</code> / <code>guru123</code> / <code>siswa123</code>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <a href="index.php" class="text-decoration-none text-muted fs-8">
                        <i class="fas fa-arrow-left me-1"></i> Kembali ke Beranda Sekolah
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function togglePass() {
    const inp  = document.getElementById('passInput');
    const icon = document.getElementById('passIcon');
    if (inp.type === 'password') {
        inp.type = 'text';
        icon.className = 'fas fa-eye-slash';
    } else {
        inp.type = 'password';
        icon.className = 'fas fa-eye';
    }
}
</script>
</body>
</html>
