<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$login_success = $_SESSION['login_success'] ?? '';
$login_error = $_SESSION['login_error'] ?? '';
$redirect_url = $_SESSION['redirect_url'] ?? '';
unset($_SESSION['login_success'], $_SESSION['login_error'], $_SESSION['redirect_url']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>SISPENDUK-LOGIN</title>
    <meta name="description" content="Sistem Pencatatan Penduduk Sebayan">
    <meta name="author" content="CodedThemes">
    <link rel="icon" href="assets/images/favicon.ico" type="image/x-icon">


    <!-- Stylesheets -->
    <link rel="stylesheet" href="../assets/guruable-master/assets/css/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/guruable-master/assets/icon/themify-icons/themify-icons.css">
    <link rel="stylesheet" href="../assets/guruable-master/assets/icon/icofont/css/icofont.css">
    <link rel="stylesheet" href="../assets/guruable-master/assets/css/style.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #ffffff;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            overflow-y: auto;
        }
        .login-container {
            max-width: 400px;
            width: 100%;
            padding: 20px;
        }
        .login-card {
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            padding: 30px;
            transition: transform 0.3s ease;
        }
        .login-card:hover {
            transform: translateY(-5px);
        }
        .logo-sambas {
            width: 80px;
            height: auto;
            display: block;
            margin: 0 auto 20px;
        }
        .text-primary {
            color: #2c3e50 !important;
        }
        .form-control {
            border: 1px solid #ced4da;
            border-radius: 8px;
            padding: 10px;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }
        .form-control:focus {
            border-color: #2c3e50;
            box-shadow: 0 0 5px rgba(44, 62, 80, 0.3);
            outline: none;
        }
        .btn-primary {
            background-color: #2c3e50;
            border: none;
            border-radius: 8px;
            padding: 12px;
            font-weight: 500;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }
        .btn-primary:hover {
            background-color: #34495e;
            transform: translateY(-2px);
        }
        .register-link a {
            color: #2c3e50;
            text-decoration: none;
            font-weight: 500;
        }
        .register-link a:hover {
            text-decoration: underline;
        }
        .checkbox-label {
            color: #2c3e50;
            font-size: 14px;
        }
        .theme-loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #ffffff;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            opacity: 1;
            transition: opacity 0.5s ease;
        }
        .theme-loader.hidden {
            opacity: 0;
            pointer-events: none;
        }
        .ball-scale {
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        @media (max-width: 576px) {
            .login-container {
                padding: 15px;
            }
            .login-card {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
   <!-- Pre-loader -->
    <div class="theme-loader">
        <div class="ball-scale">
            <div class="contain">
                <?php for ($i = 0; $i < 10; $i++) : ?>
                    <div class="ring"><div class="frame"></div></div>
                <?php endfor; ?>
            </div>
        </div>
    </div>

    <div class="login-container">
        <!-- Login Card -->
        <div class="login-card">
            <form method="POST" action="login.php" autocomplete="off">
                <img src="../gambar/logosambas.png" class="logo-sambas" alt="Logo Sambas">
                <h3 class="text-center text-primary mb-4">Masuk</h3>
                <div class="mb-3">
                    <input type="text" name="username" class="form-control" placeholder="Username" required>
                </div>
                <div class="mb-3">
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input type="checkbox" name="remember" class="form-check-input" id="remember">
                        <label class="form-check-label checkbox-label" for="remember">Ingatkan saya</label>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-100 mb-3">Masuk</button>
                <div class="register-link text-center">
                    <a href="register.php">Daftar sekarang</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Hide pre-loader after page load
        window.addEventListener('load', () => {
            const loader = document.querySelector('.theme-loader');
            setTimeout(() => {
                loader.classList.add('hidden');
            }, 500);
        });
    </script>

    <!-- SweetAlert Notifications -->
    <?php if (!empty($login_error)) : ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Gagal Login',
            text: '<?= htmlspecialchars($login_error, ENT_QUOTES, 'UTF-8') ?>',
            confirmButtonText: 'Coba Lagi',
            confirmButtonColor: '#2c3e50'
        });
    </script>
    <?php endif; ?>

<?php if (!empty($login_success) && !empty($redirect_url) && !empty($_SESSION['username'])) : ?>
<script>
    Swal.fire({
        icon: 'success',
        title: 'Selamat Datang, <?= ucwords(htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8')) ?>!',
        text: '<?= htmlspecialchars($login_success, ENT_QUOTES, 'UTF-8') ?>',
        timer: 2000,
        timerProgressBar: true,
        showConfirmButton: false
    }).then(() => {
        window.location.href = '<?= htmlspecialchars($redirect_url, ENT_QUOTES, 'UTF-8') ?>';
    });
</script>
<?php endif; ?>


</body>
</html>