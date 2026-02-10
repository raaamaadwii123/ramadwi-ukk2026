<?php
require_once 'config.php';

if (isset($_SESSION['login'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: admin/dashboard.php");
    } else {
        header("Location: siswa/dashboard.php");
    }
    exit;
}

$error = '';

if (isset($_POST['login_siswa'])) {
    $nis = mysqli_real_escape_string($conn, $_POST['nis']);

    // Check Siswa by NIS only
    $res_siswa = mysqli_query($conn, "SELECT * FROM Siswa WHERE nis = '$nis'");
    if (mysqli_num_rows($res_siswa) === 1) {
        $row = mysqli_fetch_assoc($res_siswa);
        $_SESSION['login'] = true;
        $_SESSION['nis'] = $row['nis'];
        $_SESSION['nama'] = $row['nama'];
        $_SESSION['role'] = 'siswa';
        header("Location: siswa/dashboard.php");
        exit;
    } else {
        $error = 'NIS tidak terdaftar!';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Siswa | Smart Aspirasi</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --brand-gradient: linear-gradient(135deg, #4f46e5 0%, #ffe600 100%);
            --glass-bg: rgba(255, 255, 255, 0.9);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            background-image: 
                radial-gradient(at 0% 0%, rgba(79, 70, 229, 0.1) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(14, 165, 233, 0.1) 0px, transparent 50%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow-x: hidden;
        }

        .login-card {
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.7);
            border-radius: 30px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08);
            width: 100%;
            max-width: 450px;
            padding: 40px;
            position: relative;
            overflow: hidden;
        }

        /* Dekorasi Lingkaran */
        .login-card::before {
            content: '';
            position: absolute;
            top: -50px;
            right: -50px;
            width: 150px;
            height: 150px;
            background: var(--brand-gradient);
            opacity: 0.05;
            border-radius: 50%;
        }

        .brand-logo {
            width: 64px;
            height: 64px;
            background: var(--brand-gradient);
            color: white;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin: 0 auto 20px;
            box-shadow: 0 10px 20px rgba(79, 70, 229, 0.2);
        }

        h2 {
            font-weight: 800;
            color: #1e293b;
            letter-spacing: -1px;
            margin-bottom: 8px;
        }

        .form-label {
            font-weight: 600;
            font-size: 0.85rem;
            color: #64748b;
            margin-left: 4px;
        }

        .input-group-custom {
            position: relative;
            margin-bottom: 24px;
        }

        .input-group-custom i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            transition: 0.3s;
        }

        .form-control {
            border-radius: 15px;
            padding: 14px 14px 14px 45px;
            border: 1.5px solid #e2e8f0;
            background: #fdfdfd;
            font-weight: 500;
            transition: all 0.3s;
        }

        .form-control:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
            background: #fff;
        }

        .form-control:focus + i {
            color: #4f46e5;
        }

        .btn-login {
            background: var(--brand-gradient);
            border: none;
            border-radius: 15px;
            padding: 14px;
            font-weight: 700;
            color: white;
            letter-spacing: 0.5px;
            transition: all 0.3s;
            margin-top: 10px;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 20px -5px rgba(79, 70, 229, 0.4);
            filter: brightness(1.1);
        }

        .alert-custom {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fee2e2;
            border-radius: 12px;
            padding: 12px;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .footer-text {
            font-size: 0.9rem;
            color: #64748b;
            margin-top: 30px;
        }

        .register-link {
            color: #4f46e5;
            font-weight: 700;
            text-decoration: none;
            transition: 0.2s;
        }

        .register-link:hover {
            color: #0ea5e9;
        }

        .admin-portal {
            display: inline-block;
            margin-top: 20px;
            padding: 8px 20px;
            background: #f1f5f9;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
            color: #475569;
            text-decoration: none;
            transition: 0.3s;
        }

        .admin-portal:hover {
            background: #e2e8f0;
            color: #1e293b;
        }

        /* Animasi Muncul */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .login-card {
            animation: fadeInUp 0.6s cubic-bezier(0.22, 1, 0.36, 1);
        }
    </style>
</head>
<body>

    <div class="container d-flex justify-content-center">
        <div class="login-card">
            <div class="brand-logo">
                <i class="fa-solid fa-feather-pointed"></i>
            </div>
            
            <div class="text-center mb-4">
                <h2>masuk</h2>
                <p class="text-muted small">Silakan masuk dengan NIS Anda</p>
            </div>

            <?php if ($error): ?>
                <div class="alert-custom">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span><?= $error ?></span>
                </div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="mb-3">
                    <label class="form-label">Nomor Induk Siswa</label>
                    <div class="input-group-custom">
                        <input type="number" name="nis" class="form-control" required placeholder="Masukkan NIS Anda">
                        <i class="fa-solid fa-id-card"></i>
                    </div>
                </div>

                <button type="submit" name="login_siswa" class="btn btn-login w-100 shadow">
                    Masuk Sekarang <i class="fa-solid fa-arrow-right-to-bracket ms-2"></i>
                </button>

                <div class="text-center footer-text">
                    <p class="mb-0">Belum memiliki akun? <a href="register.php" class="register-link">Daftar Akun</a></p>
                    <div class="d-flex align-items-center my-4">
                        <hr class="flex-grow-1 opacity-10">
                        <span class="mx-3 small text-uppercase opacity-50 fw-bold" style="font-size: 0.7rem;">Atau</span>
                        <hr class="flex-grow-1 opacity-10">
                    </div>
                    <a href="login_admin.php" class="admin-portal">
                        <i class="fa-solid fa-user-shield me-2"></i> kembali ke Admin
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>