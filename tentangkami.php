<?php
require_once 'dashboard/koneksi.php';

$active_menu = '';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami – Tarian Tradisional</title>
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

        /* ===== BANNER ===== */
        .tentang-banner {
            width: 100%;
            height: 80px;
            background-color: #707070;
            margin: 0 auto;
            display: flex;
            align-items: center;
            padding: 0 80px;
        }

        .tentang-banner-title {
            font-family: 'Montserrat Alternates', sans-serif;
            font-weight: 600;
            font-size: 30px;
            color: #FFFFFF;
        }

        /* ===== CONTENT ===== */
        .tentang-content {
            width: 100%;
            margin: 0 auto;
            padding: 60px 80px 80px 80px;
            display: flex;
            flex-direction: column;
        }

        .tentang-main-title {
            font-family: 'Montserrat Alternates', sans-serif;
            font-weight: 500;
            font-size: 28px;
            color: #424141;
            margin-bottom: 32px;
            line-height: 1.3;
        }

        .tentang-divider {
            width: 1119px;
            height: 1px;
            background-color: #C4C4C4;
            border: none;
            margin-bottom: 40px;
        }

        .tentang-body {
            font-family: 'Poppins', sans-serif;
            font-weight: 400;
            font-size: 16px;
            color: #424141;
            line-height: 1.8;
            max-width: 1119px;
        }

        .tentang-body p+p {
            margin-top: 20px;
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

    <!-- BANNER ABU -->
    <div class="tentang-banner">
        <span class="tentang-banner-title">Tentang Kami</span>
    </div>

    <!-- CONTENT -->
    <div class="tentang-content">
        <h2 class="tentang-main-title">Situs Budaya Tari Indonesia :<br>TarianTradisional.com</h2>
        <hr class="tentang-divider">
        <div class="tentang-body">
            <p>Website Tarian Tradisional adalah media digital yang dibuat untuk mengenalkan keberagaman seni tari
                nusantara kepada masyarakat. Website ini menjadi tempat untuk mempelajari berbagai jenis tarian daerah
                yang ada di Indonesia, mulai dari sejarah, keunikan gerakan, hingga nilai budaya yang terkandung di
                dalamnya. Informasi yang tersedia disajikan dalam bentuk teks, gambar, dan video agar lebih menarik dan
                mudah dipahami.</p>
            <p>Dalam website ini terdapat beberapa menu utama, seperti menu Tari Nusantara yang berisi penjelasan
                tentang tarian dari berbagai daerah beserta ciri khasnya. Ada juga menu Busana dan Properti Tari yang
                membahas perlengkapan yang digunakan saat pertunjukan, seperti topeng, kipas, mahkota, dan kain
                tradisional. Selain itu, tersedia menu Sejarah dan Makna Tari yang menjelaskan asal-usul serta filosofi
                dari setiap tarian tradisional.</p>
            <p>Website Tarian Tradisional juga menghadirkan halaman khusus mengenai Seniman dan Budayawan yang berisi
                informasi tentang tokoh-tokoh pelestari seni tari Indonesia. Pengunjung juga dapat melihat jadwal
                festival budaya, pertunjukan seni, dan kegiatan tari tradisional melalui menu Agenda Budaya. Tidak hanya
                itu, tersedia galeri multimedia yang memuat dokumentasi foto serta video pertunjukan tari dari berbagai
                wilayah Indonesia.</p>
            <p>Melalui website ini, diharapkan generasi muda dapat lebih mengenal dan menghargai warisan budaya
                Indonesia, sehingga seni tari tradisional tetap terjaga dan terus berkembang di masa mendatang.</p>
        </div>
    </div>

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