<?php
require_once 'dashboard/koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pustaka Indonesia – Tarian Tradisional</title>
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

        /* ===== BANNER BIRU ===== */
        .pustaka-banner {
            width: 100%;
            height: 80px;
            background-color: #21A2D1;
            display: flex;
            align-items: center;
            padding: 0 80px;
        }

        .pustaka-banner-title {
            font-family: 'Montserrat Alternates', sans-serif;
            font-weight: 600;
            font-size: 30px;
            color: #FFFFFF;
        }

        /* ===== SECTION MAIN FEATURED ===== */
        .section-featured {
            width: 100%;
            background: #FFFFFF;
            padding: 60px 80px 60px 80px;
            display: flex;
            align-items: flex-start;
            gap: 60px;
        }

        .featured-left {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 16px;
            padding-top: 8px;
        }

        .featured-tag {
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 16px;
            color: #21A2D1;
        }

        .featured-title {
            font-family: 'Montserrat Alternates', sans-serif;
            font-weight: 600;
            font-size: 30px;
            color: #483834;
            line-height: 1.3;
        }

        .featured-desc {
            font-family: 'Poppins', sans-serif;
            font-weight: 400;
            font-size: 18px;
            color: #707070;
            line-height: 1.7;
        }

        .featured-img-wrap {
            flex-shrink: 0;
            width: 617px;
            display: flex;
            flex-direction: column;
            cursor: pointer;
        }

        .featured-img-wrap .img-box {
            width: 617px;
            height: 411.33px;
            overflow: hidden;
        }

        .featured-img-wrap .img-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
            display: block;
        }

        .featured-img-wrap:hover .img-box img {
            transform: scale(1.07);
        }

        .featured-img-wrap .img-line {
            width: 617px;
            height: 8px;
            background-color: #21A2D1;
            flex-shrink: 0;
        }

        /* ===== SECTION FEATURED BAWAH (Kesenian) ===== */
        .section-featured-bottom {
            width: 100%;
            background: #FFFFFF;
            padding: 60px 80px 60px 80px;
            display: flex;
            align-items: flex-start;
            gap: 60px;
        }

        .featured-bottom-left {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 16px;
            padding-top: 8px;
        }

        .featured-bottom-tag {
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 16px;
            color: #21A2D1;
        }

        .featured-bottom-title {
            font-family: 'Montserrat Alternates', sans-serif;
            font-weight: 600;
            font-size: 30px;
            color: #483834;
            line-height: 1.3;
        }

        .featured-bottom-desc {
            font-family: 'Poppins', sans-serif;
            font-weight: 400;
            font-size: 18px;
            color: #707070;
            line-height: 1.7;
        }

        .featured-bottom-img-wrap {
            flex-shrink: 0;
            width: 617px;
            display: flex;
            flex-direction: column;
            cursor: pointer;
        }

        .featured-bottom-img-wrap .img-box {
            width: 617px;
            height: 411.33px;
            overflow: hidden;
        }

        .featured-bottom-img-wrap .img-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
            display: block;
        }

        .featured-bottom-img-wrap:hover .img-box img {
            transform: scale(1.07);
        }

        .featured-bottom-img-wrap .img-line {
            width: 617px;
            height: 8px;
            background-color: #21A2D1;
            flex-shrink: 0;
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
            justify-content: space-between;
            padding: 14px 0 16px 0;
        }

        .footer-copy {
            font-family: 'Poppins', sans-serif;
            font-weight: 400;
            font-size: 13px;
            color: #FFFFFF;
            margin-left: 19px;
        }

        .footer-back-top {
            font-family: 'Poppins', sans-serif;
            font-weight: 400;
            font-size: 13px;
            color: #FFFFFF;
            text-decoration: none;
            margin-right: 19px;
            display: flex;
            align-items: center;
            gap: 4px;
            transition: opacity 0.2s ease;
        }

        .footer-back-top:hover {
            opacity: 0.75;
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

    <!-- BANNER BIRU -->
    <div class="pustaka-banner">
        <span class="pustaka-banner-title">Pustaka Indonesia</span>
    </div>

    <!-- SECTION FEATURED ATAS: Keris -->
    <section class="section-featured">
        <div class="featured-left">
            <span class="featured-tag">Properti</span>
            <h2 class="featured-title">Keris Tradisional,<br>Identitas Nusantara</h2>
            <p class="featured-desc">
                Keris tradisional merupakan salah satu warisan budaya Nusantara yang melambangkan kehormatan,
                keberanian, dan nilai filosofi dalam kehidupan masyarakat Indonesia.
            </p>
        </div>
        <div class="featured-img-wrap">
            <div class="img-box">
                <img src="images/keris2.jpg" alt="Keris Tradisional">
            </div>
            <div class="img-line"></div>
        </div>
    </section>

    <!-- SECTION FEATURED BAWAH: Kesenian / Piso Surit -->
    <section class="section-featured-bottom">
        <div class="featured-bottom-left">
            <span class="featured-bottom-tag">Kesenian</span>
            <h2 class="featured-bottom-title">Piso Surit: Warisan<br>Budaya yang Anggun</h2>
            <p class="featured-bottom-desc">
                Tari Piso Surit merupakan tarian tradisional yang menggambarkan kelembutan, keanggunan, dan kekayaan
                budaya daerah. Gerakan yang selaras dipadukan dengan busana khas menciptakan pertunjukan yang indah dan
                memilkat
            </p>
        </div>
        <div class="featured-bottom-img-wrap">
            <div class="img-box">
                <img src="images/pisosurit.jpg" alt="Piso Surit">
            </div>
            <div class="img-line"></div>
        </div>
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
        </div>

        <div class="footer-divider"></div>

        <div class="footer-bottom">
            <span class="footer-copy">© 2025 Tarian Tradisional</span>
        </div>

    </footer>

</body>

</html>