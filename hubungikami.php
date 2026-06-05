<?php
require_once 'dashboard/koneksi.php';

$active_menu = '';
$success = false;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tentang = trim($_POST['tentang'] ?? '');
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telp = trim($_POST['telp'] ?? '');
    $pesan = trim($_POST['pesan'] ?? '');
    $setuju = isset($_POST['setuju']);

    if (!$tentang)
        $errors[] = 'Pilih topik pesan.';
    if (!$nama)
        $errors[] = 'Nama lengkap wajib diisi.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL))
        $errors[] = 'Email tidak valid.';
    if (!$pesan)
        $errors[] = 'Pesan tidak boleh kosong.';
    if (!$setuju)
        $errors[] = 'Anda harus menyetujui syarat & ketentuan.';

    if (empty($errors)) {
        $stmt = $koneksi->prepare("INSERT INTO tb_laporan (tentang, nama, email, telp, pesan) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $tentang, $nama, $email, $telp, $pesan);
        if ($stmt->execute()) {
            $success = true;
            $_POST = [];
        } else {
            $errors[] = 'Gagal mengirim pesan: ' . $koneksi->error;
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hubungi Kami – Tarian Tradisional</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat+Alternates:wght@500;600&family=Poppins:wght@400;500;600&display=swap"
        rel="stylesheet">

    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            max-width: 100%;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #FFFFFF;
            padding-top: 60px;
        }

        /* ===== NAVBAR ===== */
        .navbar {
            width: 100%;
            height: 67px;
            background-color: #2D1E17;
            display: flex;
            align-items: center;
            padding: 0 40px;
            position: fixed;
            top: 0;
            z-index: 100;
            transition: top 0.3s ease;
            overflow: visible;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            flex-shrink: 0;
            flex: 1;
        }

        .navbar-brand img {
            width: 80px;
            height: 80px;
            object-fit: contain;
            display: block;
        }

        .navbar-brand-name {
            font-family: 'Montserrat Alternates', sans-serif;
            font-weight: 600;
            font-size: 18px;
            color: #FFFFFF;
            white-space: nowrap;
            margin-right: 20px;
        }

        .navbar-nav {
            display: flex;
            align-items: center;
            gap: 40px;
            margin-right: 20px;
        }

        .navbar-nav a {
            font-family: 'Poppins', sans-serif;
            font-weight: 500;
            font-size: 16px;
            color: #FFFFFF;
            text-decoration: none;
            transition: opacity 0.2s ease;
        }

        .navbar-nav a:hover {
            opacity: 0.75;
        }

        /* ===== BANNER ===== */
        .hubungi-banner {
            width: 100%;
            height: 80px;
            background-color: #707070;
            display: flex;
            align-items: center;
            padding: 0 80px;
            position: relative;
            overflow: hidden;
        }

        .hubungi-banner-title {
            font-family: 'Montserrat Alternates', sans-serif;
            font-weight: 600;
            font-size: 30px;
            color: #FFFFFF;
            position: relative;
            z-index: 2;
        }

        /* Ornamen batik kanan banner */
        .hubungi-banner-ornamen {
            position: absolute;
            right: 0;
            top: 0;
            height: 100%;
            display: flex;
            align-items: center;
            padding-right: 40px;
            opacity: 0.35;
            z-index: 1;
        }

        .hubungi-banner-ornamen svg {
            height: 70px;
            width: auto;
        }

        /* ===== CONTENT AREA ===== */
        .hubungi-content {
            width: 100%;
            padding: 60px 80px 80px 80px;
        }

        .hubungi-main-title {
            font-family: 'Montserrat Alternates', sans-serif;
            font-weight: 500;
            font-size: 28px;
            color: #424141;
            margin-bottom: 32px;
            line-height: 1.3;
        }

        .hubungi-divider {
            width: 100%;
            height: 1px;
            background-color: #C4C4C4;
            border: none;
            margin-bottom: 48px;
        }

        /* ===== 2-COLUMN GRID ===== */
        .hubungi-grid {
            display: grid;
            grid-template-columns: 1fr 1.6fr;
            gap: 70px;
            align-items: start;
            width: 100%;
        }

        /* LEFT: Info Kontak */
        .contact-info {
            display: flex;
            flex-direction: column;
            gap: 32px;
        }

        .contact-info-heading {
            font-family: 'Montserrat Alternates', sans-serif;
            font-weight: 600;
            font-size: 22px;
            color: #483834;
            line-height: 1.4;
        }

        .contact-info-sub {
            font-family: 'Poppins', sans-serif;
            font-weight: 400;
            font-size: 14px;
            color: #707070;
            line-height: 1.7;
        }

        .contact-info-divider {
            width: 48px;
            height: 3px;
            background: #707070;
            border: none;
        }

        .contact-item {
            display: flex;
            align-items: flex-start;
            gap: 14px;
        }

        .contact-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: #F0EDEC;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .contact-item-body {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .contact-item-label {
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 13px;
            color: #483834;
        }

        .contact-item-value {
            font-family: 'Poppins', sans-serif;
            font-weight: 400;
            font-size: 13px;
            color: #707070;
            line-height: 1.5;
        }

        /* RIGHT: Form */
        .contact-form-wrap {
            background: #F2F2F2;
            border-radius: 16px;
            padding: 36px 40px;
        }

        .form-alert-success {
            background: #eaf6ea;
            border: 1px solid #358839;
            border-radius: 20px;
            padding: 14px 20px;
            font-size: 14px;
            color: #285c2b;
            margin-bottom: 28px;
        }

        .form-alert-error {
            background: #fef2f2;
            border: 1px solid #e57373;
            border-radius: 8px;
            padding: 14px 20px;
            font-size: 13px;
            color: #b91c1c;
            margin-bottom: 28px;
            line-height: 1.6;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-bottom: 20px;
        }

        .form-label {
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 13.5px;
            color: #424141;
        }

        .form-control {
            width: 100%;
            height: 44px;
            border: 1.5px solid #D9D9D9;
            border-radius: 20px;
            padding: 0 16px;
            font-family: 'Poppins', sans-serif;
            font-size: 13.5px;
            color: #333;
            background: #FFFFFF;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .form-control:focus {
            border-color: #483834;
            box-shadow: 0 0 0 3px rgba(72, 56, 52, 0.08);
        }

        .form-control::placeholder {
            color: #BDBDBD;
        }

        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%23707070' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
            background-color: #FFFFFF;
            cursor: pointer;
        }

        textarea.form-control {
            height: 130px;
            padding: 12px 16px;
            resize: vertical;
        }

        .form-row .form-group {
            margin-bottom: 0;
        }

        .form-checkbox-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 20px 0 24px 0;
        }

        .form-checkbox {
            width: 16px;
            height: 16px;
            accent-color: #483834;
            cursor: pointer;
            flex-shrink: 0;
        }

        .form-checkbox-label {
            font-family: 'Poppins', sans-serif;
            font-weight: 400;
            font-size: 13px;
            color: #707070;
            cursor: pointer;
        }

        .form-checkbox-label a {
            color: #483834;
            font-weight: 600;
            text-decoration: underline;
        }

        .btn-kirim {
            height: 44px;
            padding: 0 32px;
            background: #2D1E17;
            border: none;
            border-radius: 20px;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 14px;
            color: #FFFFFF;
            cursor: pointer;
            transition: background 0.2s ease, transform 0.15s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-kirim:hover {
            background: #483834;
            transform: translateY(-1px);
        }

        .btn-kirim:active {
            transform: translateY(0);
        }

        /* ===== FOOTER ===== */
        .footer {
            width: 100%;
            background-color: #2D1E17;
            padding: 40px 60px 0 60px;
            display: flex;
            flex-direction: column;
        }

        .footer-top {
            display: flex;
            align-items: flex-start;
        }

        .footer-brand {
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            width: 300px;
            padding-left: 20px;
        }

        .footer-brand-logo {
            display: flex;
            flex-direction: row;
            align-items: center;
            margin-bottom: -5px;
            margin-left: 10px;
        }

        .footer-brand-logo img {
            width: 80px;
            height: 80px;
            object-fit: contain;
            flex-shrink: 0;
            display: block;
        }

        .footer-brand-name {
            font-family: 'Montserrat Alternates', sans-serif;
            font-weight: 600;
            font-size: 20px;
            color: #FFFFFF;
            line-height: 1.2;
            white-space: nowrap;
            margin-left: -15px;
        }

        .footer-socials {
            display: flex;
            gap: 10px;
            margin-left: 22px;
            margin-bottom: 20px;
        }

        .social-icon {
            width: 39px;
            height: 39px;
            border-radius: 10px;
            background: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background 0.2s ease;
            text-decoration: none;
            overflow: hidden;
        }

        .social-icon:hover {
            background: rgba(255, 255, 255, 0.85);
        }

        .footer-nav {
            display: flex;
            gap: 70px;
            padding-left: 60px;
        }

        .footer-col {
            display: flex;
            flex-direction: column;
        }

        .footer-col-group {
            display: flex;
            flex-direction: column;
            gap: 28px;
        }

        .col-line {
            width: 160px;
            height: 3px;
            margin-bottom: 12px;
            display: block;
        }

        .line-white {
            background: #C4C4C4;
        }

        .line-orange {
            background: #FA955A;
        }

        .line-blue {
            background: #21A2D1;
        }

        .line-green {
            background: #358839;
        }

        .col-title {
            font-family: 'Poppins', sans-serif;
            font-weight: 500;
            font-size: 16px;
            color: #FFFFFF;
            margin-bottom: 10px;
        }

        .col-links {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .col-links a {
            font-family: 'Poppins', sans-serif;
            font-weight: 400;
            font-size: 12px;
            color: rgba(255, 255, 255, 0.75);
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .col-links a:hover {
            color: #FFFFFF;
        }

        .footer-divider {
            width: 1250px;
            height: 1px;
            background: rgba(255, 255, 255, 0.20);
            margin: 24px auto 0 auto;
        }

        .footer-bottom {
            width: 100%;
            display: flex;
            align-items: center;
            padding: 14px 0 16px 0;
        }

        .footer-copy {
            font-family: 'Poppins', sans-serif;
            font-weight: 400;
            font-size: 13px;
            color: #FFFFFF;
            margin-left: 19px;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <a href="index.php" class="navbar-brand">
            <img src="images/logoweb.png" alt="Logo Tarian Tradisional">
            <span class="navbar-brand-name">Tarian Tradisional</span>
        </a>
        <div class="navbar-nav">
            <a href="index.php" class="<?= ($active_menu ?? '') === 'beranda' ? 'active' : '' ?>">Beranda</a>
            <a href="artikel.php" class="<?= ($active_menu ?? '') === 'artikel' ? 'active' : '' ?>">Artikel</a>
            <a href="halamantokoh.php" class="<?= ($active_menu ?? '') === 'tokoh' ? 'active' : '' ?>">Tokoh</a>
        </div>
    </nav>

    <!-- BANNER dengan ornamen batik -->
    <div class="hubungi-banner">
        <span class="hubungi-banner-title">Hubungi Kami</span>
        </div>
    </div>

    <!-- CONTENT -->
    <div class="hubungi-content">
        <h2 class="hubungi-main-title">Sampaikan Pesan Anda<br>Melalui Form Di Bawah</h2>
        <hr class="hubungi-divider">

        <div class="hubungi-grid">

            <!-- KIRI: Info Kontak -->
            <div class="contact-info">
                <div>
                    <h3 class="contact-info-heading">Ada pertanyaan<br>atau masukan?</h3>
                    <hr class="contact-info-divider" style="margin-top:16px; margin-bottom:16px;">
                    <p class="contact-info-sub">Kami siap membantu. Isi form di samping atau hubungi kami langsung
                        melalui kontak berikut.</p>
                </div>

                <div class="contact-item">
                    <div class="contact-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#483834" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                            <polyline points="22,6 12,13 2,6" />
                        </svg>
                    </div>
                    <div class="contact-item-body">
                        <span class="contact-item-label">Email</span>
                        <span class="contact-item-value">tariantradisional@gmail.com</span>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#483834" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path
                                d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.6 3.38 2 2 0 0 1 3.56 1.22h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.75a16 16 0 0 0 6 6l.91-.91a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 21.73 16z" />
                        </svg>
                    </div>
                    <div class="contact-item-body">
                        <span class="contact-item-label">Telepon</span>
                        <span class="contact-item-value">08126356355<br>08142534737</span>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#483834" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10" />
                            <polyline points="12 6 12 12 16 14" />
                        </svg>
                    </div>
                    <div class="contact-item-body">
                        <span class="contact-item-label">Jam Operasional</span>
                        <span class="contact-item-value">Senin – Jumat, 08.00 – 17.00 WIB</span>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#483834" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                            <circle cx="12" cy="10" r="3" />
                        </svg>
                    </div>
                    <div class="contact-item-body">
                        <span class="contact-item-label">Alamat</span>
                        <span class="contact-item-value">SMKN 4 Malang<br>Jl. Tanimbar No.22, Kasin,<br>Kec. Klojen,
                            Kota Malang,<br>Jawa Timur 65117</span>
                    </div>
                </div>
            </div>

            <!-- KANAN: Form -->
            <div class="contact-form-wrap">

                <?php if ($success): ?>
                    <div class="form-alert-success">
                        Pesan Anda berhasil dikirim! Kami akan segera membaca laporan Anda.
                    </div>
                <?php endif; ?>

                <?php if (!empty($errors)): ?>
                    <div class="form-alert-error">
                        <?php foreach ($errors as $e): ?>
                            • <?= htmlspecialchars($e) ?><br>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">

                    <div class="form-group">
                        <label class="form-label" for="tentang">Tentang <span>*</span></label>
                        <select class="form-control" id="tentang" name="tentang">
                            <option value="" disabled <?= empty($_POST['tentang']) ? 'selected' : '' ?>>Pilih Topik Pesan
                            </option>
                            <option value="Pertanyaan Umum" <?= ($_POST['tentang'] ?? '') === 'Pertanyaan Umum' ? 'selected' : '' ?>>Pertanyaan Umum</option>
                            <option value="Saran & Masukan" <?= ($_POST['tentang'] ?? '') === 'Saran & Masukan' ? 'selected' : '' ?>>Saran & Masukan</option>
                            <option value="Kerja Sama" <?= ($_POST['tentang'] ?? '') === 'Kerja Sama' ? 'selected' : '' ?>>
                                Kerja Sama</option>
                            <option value="Laporan Konten" <?= ($_POST['tentang'] ?? '') === 'Laporan Konten' ? 'selected' : '' ?>>Laporan Konten</option>
                            <option value="Lainnya" <?= ($_POST['tentang'] ?? '') === 'Lainnya' ? 'selected' : '' ?>>
                                Lainnya</option>
                        </select>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="nama">Nama Lengkap <span>*</span></label>
                            <input class="form-control" type="text" id="nama" name="nama" placeholder="Nama Lengkap"
                                value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="email">Email <span>*</span></label>
                            <input class="form-control" type="email" id="email" name="email"
                                placeholder="EmailAnda@gmail.com"
                                value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="telp">Nomor Telepon</label>
                        <input class="form-control" type="tel" id="telp" name="telp" placeholder="08xxxxxxxxxx"
                            value="<?= htmlspecialchars($_POST['telp'] ?? '') ?>">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="pesan">Pesan Anda <span>*</span></label>
                        <textarea class="form-control" id="pesan" name="pesan"
                            placeholder="Ketik pesan Anda di sini..."><?= htmlspecialchars($_POST['pesan'] ?? '') ?></textarea>
                    </div>

                    <div class="form-checkbox-wrap">
                        <input class="form-checkbox" type="checkbox" id="setuju" name="setuju"
                            <?= isset($_POST['setuju']) ? 'checked' : '' ?>>
                        <label class="form-checkbox-label" for="setuju">
                            Saya menyetujui semua <a href="#">peraturan &amp; ketentuan</a> yang berlaku.
                        </label>
                    </div>

                    <button type="submit" class="btn-kirim">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="22" y1="2" x2="11" y2="13" />
                            <polygon points="22 2 15 22 11 13 2 9 22 2" />
                        </svg>
                        Kirim Pesan
                    </button>

                </form>
            </div>

        </div><!-- /.hubungi-grid -->
    </div><!-- /.hubungi-content -->

    <!-- FOOTER -->
    <footer class="footer">
        <div class="footer-top">

            <div class="footer-brand">
                <div class="footer-brand-logo">
                    <img src="images/logoweb.png" alt="Logo Tarian Tradisional">
                    <span class="footer-brand-name">Tarian Tradisional</span>
                </div>
                <div class="footer-socials">
                    <a href="#" class="social-icon" aria-label="Instagram">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#1C1005" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="2" width="20" height="20" rx="5" ry="5" />
                            <circle cx="12" cy="12" r="4" />
                            <circle cx="17.5" cy="6.5" r="1" fill="#1C1005" stroke="none" />
                        </svg>
                    </a>
                    <a href="#" class="social-icon" aria-label="Facebook">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#1C1005" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z" />
                        </svg>
                    </a>
                    <a href="#" class="social-icon" aria-label="X / Twitter">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#1C1005" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 4l16 16M4 20L20 4" />
                        </svg>
                    </a>
                    <a href="#" class="social-icon" aria-label="TikTok">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#1C1005" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5" />
                        </svg>
                    </a>
                </div>
            </div>

            <div class="footer-nav">
                <div class="footer-col-group">
                    <div class="footer-col">
                        <span class="col-line line-white"></span>
                        <span class="col-title">Tarian Tradisional</span>
                        <div class="col-links">
                            <a href="tentangkami.php">Tentang Kami</a>
                            <a href="hubungikami.php">Hubungi Kami</a>
                        </div>
                    </div>
                    <div class="footer-col">
                        <span class="col-line line-orange"></span>
                        <span class="col-title">Agenda Budaya</span>
                        <div class="col-links">
                            <a href="halamanagendabudaya.php">Festival</a>
                        </div>
                    </div>
                </div>

                <div class="footer-col">
                    <span class="col-line line-blue"></span>
                    <span class="col-title">Pustaka Indonesia</span>
                    <div class="col-links">
                        <a href="halamanpustakaindonesia.php">Kesenian</a>
                        <a href="halamanpustakaindonesia.php">Properti</a>
                        <a href="halamanpustakaindonesia.php">Tradisi</a>
                    </div>
                </div>

                <div class="footer-col">
                    <span class="col-line line-green"></span>
                    <span class="col-title">Tokoh Tari</span>
                    <div class="col-links">
                        <a href="halamantokoh.php">Tokoh</a>
                    </div>
                </div>
            </div>

        </div><!-- /.footer-top -->

        <div class="footer-divider"></div>

        <div class="footer-bottom">
            <span class="footer-copy">© 2025 Tarian Tradisional</span>
        </div>

    </footer>

    <script>
        let lastScrollY = window.scrollY;
        const navbar = document.querySelector('.navbar');
        window.addEventListener('scroll', () => {
            if (window.scrollY > lastScrollY && window.scrollY > 80) {
                navbar.style.top = '-80px';
            } else {
                navbar.style.top = '0';
            }
            lastScrollY = window.scrollY;
        });
    </script>

</body>

</html>