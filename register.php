<?php
require_once 'config.php';

if (isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

$error = '';
$success = '';

if (isset($_POST['register'])) {
    $nis = mysqli_real_escape_string($conn, $_POST['nis']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $kelas = mysqli_real_escape_string($conn, $_POST['kelas']);

    // Validasi NIS unik
    $check_nis = mysqli_query($conn, "SELECT nis FROM Siswa WHERE nis = '$nis'");
    if (mysqli_num_rows($check_nis) > 0) {
        $error = "NIS sudah terdaftar!";
    } else {
        $query = "INSERT INTO Siswa (nis, nama, kelas) VALUES ('$nis', '$nama', '$kelas')";
        
        if (mysqli_query($conn, $query)) {
            $success = "Registrasi berhasil! Silakan login dengan NIS Anda.";
        } else {
            $error = "Gagal melakukan registrasi.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Siswa - Aspirasi Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #f3a600 0%, #764ba2 100%);
            --accent-color: #00d2ff;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f4f7fe;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            margin: 0;
            background-image: 
                radial-gradient(at 0% 0%, rgba(102, 126, 234, 0.15) 0, transparent 50%), 
                radial-gradient(at 100% 100%, rgba(118, 75, 162, 0.15) 0, transparent 50%);
        }

        .register-card {
            background: white;
            border: none;
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.05);
            width: 100%;
            max-width: 480px;
            overflow: hidden;
        }

        .card-header-accent {
            background: var(--primary-gradient);
            padding: 40px 30px;
            text-align: center;
            color: white;
        }

        .card-header-accent i {
            font-size: 3rem;
            margin-bottom: 15px;
            opacity: 0.9;
        }

        .card-header-accent h3 {
            font-weight: 700;
            letter-spacing: -0.5px;
            margin-bottom: 5px;
        }

        .form-container {
            padding: 40px;
        }

        .form-label {
            font-weight: 600;
            color: #4a5568;
            font-size: 0.9rem;
            margin-bottom: 8px;
        }

        .input-group-text {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-right: none;
            color: #a0aec0;
            border-radius: 12px 0 0 12px;
        }

        .form-control {
            border: 1px solid #e2e8f0;
            padding: 12px 15px;
            border-radius: 12px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background-color: #f8fafc;
        }

        .form-control:focus {
            background-color: #fff;
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
            outline: none;
        }

        .input-with-icon {
            display: flex;
        }

        .input-with-icon .form-control {
            border-top-left-radius: 0;
            border-bottom-left-radius: 0;
        }

        .btn-register {
            background: var(--primary-gradient);
            border: none;
            padding: 14px;
            border-radius: 12px;
            font-weight: 700;
            color: white;
            margin-top: 10px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 15px rgba(102, 126, 234, 0.3);
            color: white;
        }

        .login-link {
            color: #667eea;
            text-decoration: none;
            font-weight: 700;
        }

        .login-link:hover {
            text-decoration: underline;
        }

        /* Alert Customization */
        .alert {
            border-radius: 12px;
            font-size: 0.85rem;
            font-weight: 500;
            border: none;
        }
    </style>
</head>
<body>

    <div class="register-card">
        <div class="card-header-accent">
            <i class="fas fa-user-plus"></i>
            <h3>pengaduan Akun</h3>
            <p class="mb-0 opacity-75">Bergabunglah untuk menyuarakan aspirasimu</p>
        </div>

        <div class="form-container">
            <?php if ($error): ?>
                <div class="alert alert-danger d-flex align-items-center mb-4">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <div><?= $error ?></div>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success d-flex align-items-center mb-4">
                    <i class="fas fa-check-circle me-2"></i>
                    <div><?= $success ?></div>
                </div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="mb-3">
                    <label class="form-label">Nomor Induk Siswa (NIS)</label>
                    <div class="input-with-icon">
                        <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                        <input type="number" name="nis" class="form-control" required placeholder="Contoh: 123456">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <div class="input-with-icon">
                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                        <input type="text" name="nama" class="form-control" required placeholder="Nama lengkap sesuai rapor">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Kelas</label>
                    <div class="input-with-icon">
                        <span class="input-group-text"><i class="fas fa-graduation-cap"></i></span>
                        <input type="text" name="kelas" class="form-control" required placeholder="Contoh: XII RPL 1">
                    </div>
                </div>

                <button type="submit" name="register" class="btn btn-register w-100 mb-3 shadow-sm">
                    Buat Akun Sekarang
                </button>

                <div class="text-center mt-4">
                    <p class="text-muted small mb-0">Sudah punya akun? 
                        <a href="index.php" class="login-link">Login Disini</a>
                    </p>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>