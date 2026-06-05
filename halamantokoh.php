<?php
require_once 'dashboard/koneksi.php';

$active_menu = 'tokoh';

$query = "SELECT * FROM artikel WHERE kategori = 'Tokoh' ORDER BY id DESC";
$result = mysqli_query($koneksi, $query);

$all_tokoh = [];
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $all_tokoh[] = $row;
    }
}

$featured_tokoh = null;
$tokoh_grid_list = [];

if (!empty($all_tokoh)) {
    // 1. Cari artikel yang memiliki id = 46 untuk dijadikan Tokoh Utama
    foreach ($all_tokoh as $tokoh) {
        if ((int) $tokoh['id'] === 46) {
            $featured_tokoh = $tokoh;
            break;
        }
    }

    // 2. Jika artikel ID 46 tidak ditemukan di database, gunakan data pertama sebagai backup
    if (!$featured_tokoh) {
        $featured_tokoh = $all_tokoh[0];
    }

    // 3. Masukkan semua artikel KECUALI yang dijadikan featured_tokoh ke dalam grid list
    foreach ($all_tokoh as $tokoh) {
        if ($tokoh['id'] != $featured_tokoh['id']) {
            $tokoh_grid_list[] = $tokoh;
        }
    }

    // 4. Potong list untuk baris 1 dan baris 2 (masing-masing maksimal 4 data)
    $tokoh_main_list = array_slice($tokoh_grid_list, 0, 4);
    $tokoh_extra_list = array_slice($tokoh_grid_list, 4, 4);
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tokoh – Tarian Tradisional</title>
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
            max-width:100%;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #FFFFFF;
            padding-top: 60px;
        }

        /* navbar */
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

        /* tokoh hijau */
        .tokoh-banner {
            width: 100%;
            height: 80px;
            background-color: #358839;
            margin: 0 auto;
            display: flex;
            align-items: center;
            padding: 0 80px;
        }

        .tokoh-banner-title {
            font-family: 'Montserrat Alternates', sans-serif;
            font-weight: 600;
            font-size: 30px;
            color: #FFFFFF;
        }

        /* hero */
        .tokoh-hero-wrap {
            width: 100%;
            margin: 0 auto;
            position: relative;
        }

        .tokoh-hero-img {
            width: 100%;
            height: 720px;
            object-fit: cover;
            display: block;
        }

        .tokoh-hero-wrap::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 50%;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.55) 0%, rgba(0, 0, 0, 0) 100%);
            pointer-events: none;
        }

        .tokoh-hero-overlay-text {
            position: absolute;
            bottom: 48px;
            left: 80px;
            z-index: 2;
            font-family: 'Montserrat Alternates', sans-serif;
            font-weight: 600;
            font-size: 32px;
            color: #FFFFFF;
            line-height: 1.3;
            max-width: 560px;
        }

        /* section maestro */
        .section-maestro {
            width: 100%;
            background-color: #FFFFFF;
            margin: 0 auto;
            padding: 60px 80px 80px 80px;
            display: flex;
            flex-direction: column;
        }

        .maestro-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
        }

        .maestro-header-title {
            font-family: 'Montserrat Alternates', sans-serif;
            font-weight: 600;
            font-size: 30px;
            color: #358839;
        }

        .btn-lihat-tokoh {
            height: 46px;
            padding: 0 28px;
            border: 1.5px solid #483834;
            border-radius: 20px;
            background: transparent;
            font-family: 'Poppins', sans-serif;
            font-weight: 500;
            font-size: 14px;
            color: #483834;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: background 0.2s ease, color 0.2s ease;
            flex-shrink: 0;
        }

        .btn-lihat-tokoh:hover {
            background: #483834;
            color: #FFFFFF;
        }

        .maestro-divider {
            width: 1120px;
            height: 1px;
            background-color: #C4C4C4;
            opacity: 0.8;
            margin: 0 auto 48px auto;
            border: none;
        }

        .tokoh-featured-tag {
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 18px;
            color: #358839;
            margin-bottom: 8px;
        }

        .tokoh-main {
            display: flex;
            align-items: flex-start;
            gap: 60px;
            margin-bottom: 56px;
        }

        .tokoh-main-left {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 16px;
            padding-top: 8px;
        }

        .tokoh-main-title {
            font-family: 'Montserrat Alternates', sans-serif;
            font-weight: 600;
            font-size: 30px;
            color: #483834;
            line-height: 1.3;
        }

        .tokoh-main-desc {
            font-family: 'Poppins', sans-serif;
            font-weight: 400;
            font-size: 16px;
            color: #707070;
            line-height: 1.7;
        }

        .tokoh-main-img-wrap {
            flex-shrink: 0;
            width: 595.5px;
            display: flex;
            flex-direction: column;
            cursor: pointer;
        }

        .tokoh-main-img-wrap .img-box {
            width: 595.5px;
            height: 397px;
            overflow: hidden;
        }

        .tokoh-main-img-wrap .img-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
            display: block;
        }

        .tokoh-main-img-wrap:hover .img-box img {
            transform: scale(1.07);
        }

        .tokoh-main-img-wrap .img-line {
            width: 595.5px;
            height: 8px;
            background-color: #358839;
            flex-shrink: 0;
        }

        .grid-divider {
            width: 100%;
            height: 1px;
            background-color: #C4C4C4;
            opacity: 0.8;
            margin: 0 auto 48px auto;
            border: none;
        }

        .tokoh-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 28px;
            width: 100%;
            justify-content: space-between;
            margin-bottom: 48px;
        }

        .tokoh-card {
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            cursor: pointer;
        }

        .tokoh-card-img-wrap {

            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .tokoh-card-img-wrap .img-box {
            width: 100%;
            height: 100%;
            overflow: hidden;
        }

        .tokoh-card-img-wrap .img-box img {
            aspect-ratio: 1/1;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
            display: block;
        }

        .tokoh-card:hover .tokoh-card-img-wrap .img-box img {
            transform: scale(1.07);
        }

        .tokoh-card-img-wrap .img-line {
            width: 100%;
            height: 8px;
            background-color: #358839;
            flex-shrink: 0;
        }

        .tokoh-card-label {
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 16px;
            color: #358839;
            margin-top: 20px;
            margin-bottom: 6px;
        }

        .tokoh-card-name {
            font-family: 'Poppins', sans-serif;
            font-weight: 400;
            font-size: 14px;
            color: #707070;
            line-height: 1.5;
        }

        .quote-divider-top {
            width: 640px;
            height: 1px;
            background-color: #C4C4C4;
            opacity: 0.8;
            margin: 0 auto 32px auto;
            border: none;
        }

        .tokoh-quote-wrapper {
            width: 640px;
            margin: 0 auto;
            position: relative;
            padding: 0 0 32px 0;
        }

        .quote-icon-top {
            width: 30px;
            height: 30px;
            object-fit: contain;
            display: block;
            margin-bottom: 16px;
        }

        .tokoh-quote-text {
            font-family: 'Montserrat Alternates', sans-serif;
            font-weight: 500;
            font-size: 16px;
            color: #483834;
            text-align: center;
            line-height: 1.7;
        }

        .quote-icon-bottom {
            width: 30px;
            height: 30px;
            object-fit: contain;
            display: block;
            margin-left: auto;
            margin-top: 16px;
        }

        .quote-divider-bottom {
            width: 640px;
            height: 1px;
            background-color: #C4C4C4;
            opacity: 0.8;
            margin: 0 auto;
            border: none;
        }

        /* ===== FOOTER ===== */
        .footer {
            width: 100%;
            background-color: #2D1E17;
            padding: 40px 60px 0 60px;
            display: flex;
            flex-direction: column;
            margin: 0 auto;
        }

        .footer-top {
            display: flex;
            align-items: flex-start;
            flex: 1;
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
            gap: 0;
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
            padding-left: 0;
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
            <a href="index.php" class="<?= $active_menu === 'beranda' ? 'active' : '' ?>">Beranda</a>
            <a href="artikel.php" class="<?= $active_menu === 'artikel' ? 'active' : '' ?>">Artikel</a>
            <a href="halamantokoh.php" class="<?= $active_menu === 'tokoh' ? 'active' : '' ?>">Tokoh</a>
        </div>
    </nav>

    <!-- BANNER HIJAU -->
    <div class="tokoh-banner">
        <span class="tokoh-banner-title">Tokoh</span>
    </div>

    <!-- HERO + OVERLAY TEXT -->
    <div class="tokoh-hero-wrap">
        <img class="tokoh-hero-img" src="images/halamantokoh.png" alt="Hero Tokoh">
        <div class="tokoh-hero-overlay-text">
            Kumpulan Tokoh &amp; Maestro<br>Tari di Indonesia
        </div>
    </div>

    <!-- SECTION MAESTRO -->
    <section class="section-maestro">

        <div class="maestro-header">
            <span class="maestro-header-title">Tokoh</span>
            <a href="#" class="btn-lihat-tokoh">Lihat Selengkapnya</a>
        </div>

        <hr class="maestro-divider">

        <?php if ($featured_tokoh): ?>
            <div class="tokoh-main">
                <div class="tokoh-main-left">
                    <span class="tokoh-featured-tag">Tokoh</span>
                    <h2 class="tokoh-main-title"><?= htmlspecialchars($featured_tokoh['title']) ?></h2>
                    <p class="tokoh-main-desc">
                        <?= htmlspecialchars(mb_substr(str_replace(['#', '—'], '', strip_tags($featured_tokoh['content'])), 0, 300)) ?>...
                    </p>
                </div>
                <a href="detail_artikel.php?id=<?= $featured_tokoh['id'] ?>" class="tokoh-main-img-wrap"
                    style="text-decoration: none; color: inherit;">
                    <div class="img-box">
                        <img src="dashboard/upload/<?= htmlspecialchars($featured_tokoh['image']) ?>"
                            alt="<?= htmlspecialchars($featured_tokoh['title']) ?>"
                            onerror="this.src='images/placeholder.png'">
                    </div>
                    <div class="img-line"></div>
                </a>
            </div>
        <?php endif; ?>
        <hr class="grid-divider">

        <!-- Grid 4 Tokoh Cards (baris 1) -->
        <div class="tokoh-grid"
            style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 28px; justify-content: space-between; margin-bottom: 48px;">
            <?php
            // Menggabungkan kedua list menjadi 1 bagian tanpa mengubah script PHP di atas
            $semua_grid_tokoh = array_merge($tokoh_main_list, $tokoh_extra_list);
            ?>

            <?php foreach ($semua_grid_tokoh as $tokoh): ?>
                <a href="detail_artikel.php?id=<?= $tokoh['id'] ?>" class="tokoh-card"
                    style="text-decoration: none; color: inherit;">
                    <div class="tokoh-card-img-wrap">
                        <div class="img-box">
                            <img src="dashboard/upload/<?= htmlspecialchars($tokoh['image']) ?>"
                                alt="<?= htmlspecialchars($tokoh['title']) ?>" onerror="this.src='images/placeholder.png'">
                        </div>
                        <div class="img-line"></div>
                    </div>
                    <span class="tokoh-card-label">Tokoh</span>
                    <span class="tokoh-card-name"><?= htmlspecialchars($tokoh['title']) ?></span>
                </a>
            <?php endforeach; ?>
        </div>

        <hr class="quote-divider-top">

        <div class="tokoh-quote-wrapper">
            <img class="quote-icon-top" src="images/petikbiruatas.png" alt="Quote">
            <p class="tokoh-quote-text">
                Terima kasih kepada para maestro dan tokoh tari Indonesia yang telah menjaga dan melestarikan seni tari
                tradisional. Berkat dedikasi mereka, budaya Indonesia tetap hidup dan dikenal hingga generasi sekarang.
            </p>
            <img class="quote-icon-bottom" src="images/petikbiru.png" alt="Quote">
        </div>

        <hr class="quote-divider-bottom">

    </section>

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
                            <a href="#">Festival</a>
                        </div>
                    </div>
                </div>

                <div class="footer-col">
                    <span class="col-line line-blue"></span>
                    <span class="col-title">Pustaka Indonesia</span>
                    <div class="col-links">
                        <a href="#">Kesenian</a>
                        <a href="#">Properti</a>
                        <a href="#">Tradisi</a>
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
        </div>

        <div class="footer-divider"></div>

        <div class="footer-bottom">
            <span class="footer-copy">© 2025 Tarian Tradisional</span>

        </div>

    </footer>

</body>

</html>