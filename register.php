<?php
require_once 'dashboard/koneksi.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi_password'] ?? '';

    if (empty($email) || empty($password) || empty($konfirmasi)) {
        $error = 'Semua kolom harus diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format e-mail tidak valid.';
    } elseif (strlen($password) < 8) {
        $error = 'Password minimal 8 karakter.';
    } elseif ($password !== $konfirmasi) {
        $error = 'Konfirmasi password tidak cocok.';
    } else {
        // Cek apakah email sudah terdaftar
        $stmt = $pdo->prepare("SELECT id FROM admin WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $error = 'E-mail sudah terdaftar.';
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $insert = $pdo->prepare("INSERT INTO admin (email, password) VALUES (?, ?)");
            $insert->execute([$email, $hashed]);
            $success = 'Pendaftaran berhasil! Silakan login.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar – Tarian Tradisional</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat+Alternates:wght@600&family=Poppins:wght@400;500;600&display=swap"
        rel="stylesheet">

    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --bg-dark: #1C1005;
            --btn-bg: #8B5A3C;
            --input-bg: rgba(72, 56, 52, 0.50);
            --text-white: #FFFFFF;
        }

        html,
        body {
            height: 100%;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-dark);
            min-height: 100vh;
            overflow: hidden;
            position: relative;
        }

        .bg-image {
            position: fixed;
            top: 0;
            right: 0;
            width: 40%;
            height: 100%;
            object-fit: cover;
            object-position: center top;
            z-index: 0;
        }

        .bg-overlay {
            position: fixed;
            inset: 0;
            z-index: 1;
            pointer-events: none;
            background: linear-gradient(to right,
                    #1C1005 0%,
                    #1C1005 55%,
                    rgba(28, 16, 5, 0.90) 63%,
                    rgba(28, 16, 5, 0.60) 72%,
                    rgba(28, 16, 5, 0.25) 85%,
                    rgba(28, 16, 5, 0.05) 100%);
        }

        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            display: flex;
            align-items: center;
            padding: 16px 32px;
            z-index: 10;
        }

        .navbar a {
            display: flex;
            align-items: center;
            text-decoration: none;
        }

        .navbar .logo-img {
            width: 80px;
            height: 80px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .navbar-brand {
            font-family: 'Montserrat Alternates', sans-serif;
            font-weight: 600;
            font-size: 18px;
            color: #FFFFFF;
            line-height: 1;
            margin-left: -20px;
        }

        @media (max-width: 675px) {
            .navbar {
                padding: 0 5px;
            }

            .navbar-brand {
                margin-left: -10px;
            }
        }

        main {
            position: relative;
            z-index: 5;
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-height: 100vh;
            padding: 100px 0 60px 100px;
        }

        .form-wrapper {
            display: flex;
            flex-direction: column;
            width: fit-content;
        }

        h1.title {
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 35px;
            color: #FFFFFF;
            line-height: 1.2;
            margin-bottom: 32px;
            text-align: center;
        }

        .msg {
            width: 391px;
            padding: 10px 16px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 400;
            margin-bottom: 14px;
        }

        .msg.error {
            background: rgba(180, 40, 40, 0.25);
            color: #ffaaaa;
            border: 1px solid rgba(180, 40, 40, 0.45);
        }

        .msg.success {
            background: rgba(40, 140, 80, 0.25);
            color: #aaffcc;
            border: 1px solid rgba(40, 140, 80, 0.45);
        }

        .input-group {
            display: flex;
            flex-direction: column;
            gap: 14px;
            margin-bottom: 24px;
        }

        .input-field {
            width: 391px;
            height: 54px;
            background: var(--input-bg);
            border: none;
            border-radius: 20px;
            padding: 0 22px;
            font-family: 'Poppins', sans-serif;
            font-weight: 400;
            font-size: 14px;
            color: #FFFFFF;
            outline: none;
            transition: background 0.25s ease;
        }

        .input-field::placeholder {
            color: rgba(255, 255, 255, 0.50);
        }

        .input-field:focus {
            background: rgba(72, 56, 52, 0.80);
            box-shadow: 0 0 0 1.5px rgba(139, 90, 60, 0.60);
        }

        /* Garis pemisah tipis antara Password & Konfirmasi Password */
        .input-divider {
            width: 391px;
            height: 1px;
            background: rgba(255, 255, 255, 0.10);
            border-radius: 1px;
        }

        .btn-wrap {
            display: flex;
            justify-content: center;
        }

        .btn-daftar {
            width: 193px;
            height: 54px;
            background: #8B5A3C;
            border: none;
            border-radius: 20px;
            font-family: 'Poppins', sans-serif;
            font-weight: 500;
            font-size: 14px;
            color: #FFFFFF;
            cursor: pointer;
            letter-spacing: 0.03em;
            transition: background 0.22s ease, transform 0.15s ease;
        }

        .btn-daftar:hover {
            background: #a06644;
            transform: translateY(-1px);
        }

        .btn-daftar:active {
            transform: translateY(0);
        }

        .sudah-akun {
            text-align: center;
            margin-top: 16px;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            font-weight: 400;
            color: #FFFFFF;
        }

        .link-login {
            color: #2153D1;
            text-decoration: none;
            font-weight: 500;
        }

        .link-login:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            main {
                padding: 100px 28px 40px;
            }

            .input-field,
            .btn-daftar,
            .msg,
            .input-divider {
                width: 100%;
            }

            .bg-image {
                width: 100%;
                opacity: 0.12;
            }
        }
    </style>
</head>

<body>

    <img class="bg-image" src="images/fototariregiester.png" alt="Penari Tradisional">
    <div class="bg-overlay"></div>

    <nav class="navbar">
        <a href="index.php">
            <img class="logo-img" src="images/logoweb.png" alt="Logo Tarian Tradisional">
            <span class="navbar-brand">Tarian Tradisional</span>
        </a>
    </nav>

    <main>
        <div class="form-wrapper">

            <h1 class="title">Daftar</h1>

            <?php if ($error): ?>
                <div class="msg error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="msg success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <form method="POST" action="" novalidate>

                <div class="input-group">
                    <input class="input-field" type="email" name="email" placeholder="E-mail"
                        value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" autocomplete="email" required>

                    <input class="input-field" type="password" name="password" placeholder="Password"
                        autocomplete="new-password" required>

                    <div class="input-divider"></div>

                    <input class="input-field" type="password" name="konfirmasi_password"
                        placeholder="Konfirmasi Password" autocomplete="new-password" required>
                </div>

                <div class="btn-wrap">
                    <button type="submit" class="btn-daftar">Daftar</button>
                </div>

                <p class="sudah-akun">Sudah punya akun? <a href="login.php" class="link-login">Login</a></p>

            </form>
        </div>
    </main>

</body>

</html>