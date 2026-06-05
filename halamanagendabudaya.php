<?php
require_once 'dashboard/koneksi.php';

$active_menu = 'agenda';

$agenda_list = [
    [
        'img' => 'images/pestatradisionalnusantara.png',
        'label' => 'Festival',
        'judul' => 'Pesta Tari Tradisional Nusantara',
        'tanggal' => '15 – 18 Agustus 2024',
        'venue' => 'Taman Budaya Surabaya',
        'alamat' => '( JL. Genteng Kali No. 85 )',
        'jam' => '18.00 – 22.00 WIB',
        'tiket' => 'Gratis',
    ],
    [
        'img' => 'images/seninusantara.png',
        'label' => 'Festival',
        'judul' => 'Pesta Seni Nusantara',
        'tanggal' => '19 – 22 Agustus 2024',
        'venue' => 'Taman Budaya Surabaya',
        'alamat' => '( JL. Genteng Kali No. 85 )',
        'jam' => null,
        'tiket' => 'Gratis',
    ],
    [
        'img' => 'images/gemabudaya.png',
        'label' => 'Festival',
        'judul' => 'Gema Budaya Nusantara',
        'tanggal' => '11 – 15 Agustus 2024',
        'venue' => 'Lapangan Gasibu Bandung, Jawa Barat',
        'alamat' => null,
        'jam' => null,
        'tiket' => 'Gratis',
    ],
];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda Budaya – Tarian Tradisional</title>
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

        /* ===== BANNER ORANGE ===== */
        .agenda-banner {
            width: 100%;
            height: 80px;
            background-color: #FA955A;
            display: flex;
            align-items: center;
            padding: 0 80px;
        }

        .agenda-banner-title {
            font-family: 'Montserrat Alternates', sans-serif;
            font-weight: 600;
            font-size: 30px;
            color: #FFFFFF;
        }

        /* ===== HERO ===== */
        .agenda-hero-wrap {
            width: 100%;
            position: relative;
        }

        .agenda-hero-img {
            width: 100%;
            height: 853px;
            object-fit: cover;
            display: block;
        }

        .agenda-hero-wrap::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 50%;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.55) 0%, rgba(0, 0, 0, 0) 100%);
            pointer-events: none;
        }

        .agenda-hero-overlay-text {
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

        /* ===== SECTION AGENDA ===== */
        .section-agenda {
            width: 100%;
            background-color: #FFFFFF;
            padding: 60px 80px 80px 80px;
            display: flex;
            flex-direction: column;
        }

        .agenda-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
        }

        .agenda-header-title {
            font-family: 'Montserrat Alternates', sans-serif;
            font-weight: 600;
            font-size: 30px;
            color: #FA955A;
        }

        .btn-lihat {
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
            gap: 6px;
            text-decoration: none;
            transition: background 0.2s ease, color 0.2s ease;
            flex-shrink: 0;
        }

        .btn-lihat:hover {
            background: #483834;
            color: #FFFFFF;
        }

        .agenda-divider {
            width: 100%;
            height: 1px;
            background-color: #C4C4C4;
            opacity: 0.8;
            margin: 0 auto 48px auto;
            border: none;
        }

        /* ===== CARD GRID ===== */
        .agenda-grid {
            display: flex;
            gap: 28px;
            justify-content: flex-start;
        }

        .agenda-card {
            width: 330px;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            cursor: pointer;
        }

        .agenda-card-img-wrap {
            width: 330px;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .agenda-card-img-wrap .img-box {
            width: 330px;
            height: 429px;
            overflow: hidden;
        }

        .agenda-card-img-wrap .img-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
            display: block;
        }

        .agenda-card:hover .agenda-card-img-wrap .img-box img {
            transform: scale(1.07);
        }

        .agenda-card-img-wrap .img-line {
            width: 330px;
            height: 8px;
            background-color: #FA955A;
            flex-shrink: 0;
        }

        /* ===== CARD TEXT ===== */
        .agenda-card-label {
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 16px;
            color: #FA955A;
            margin-top: 16px;
            margin-bottom: 6px;
        }

        .agenda-card-judul {
            font-family: 'Montserrat Alternates', sans-serif;
            font-weight: 600;
            font-size: 20px;
            color: #483834;
            line-height: 1.3;
            margin-bottom: 14px;
        }

        .agenda-info-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .agenda-info-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .agenda-info-item img {
            width: 28px;
            height: 28px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .agenda-info-text {
            font-family: 'Poppins', sans-serif;
            font-weight: 400;
            font-size: 16px;
            color: #757575;
            line-height: 1.5;
        }

        .agenda-info-text .venue-name {
            display: block;
            font-size: 16px;
            color: #757575;
        }

        svg {
            width: 24px;
            height: 24px;
        }

        .agenda-info-text .venue-address {
            display: block;
            font-size: 14px;
            color: #757575;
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
            <a href="index.php" class="<?= ($active_menu ?? '') === 'beranda' ? 'active' : '' ?>">Beranda</a>
            <a href="artikel.php" class="<?= ($active_menu ?? '') === 'artikel' ? 'active' : '' ?>">Artikel</a>
            <a href="halamantokoh.php" class="<?= ($active_menu ?? '') === 'tokoh' ? 'active' : '' ?>">Tokoh</a>
        </div>
    </nav>

    <!-- BANNER ORANGE -->
    <div class="agenda-banner">
        <span class="agenda-banner-title">Agenda Budaya</span>
    </div>

    <!-- HERO -->
    <div class="agenda-hero-wrap">
        <img class="agenda-hero-img" src="images/banneragenda.png" alt="Agenda Budaya Hero">
        <div class="agenda-hero-overlay-text">
            Kumpulan Acara &amp; Kegiatan<br>Menarik
        </div>
    </div>

    <!-- SECTION AGENDA -->
    <section class="section-agenda">

        <div class="agenda-header">
            <span class="agenda-header-title">Agenda budaya</span>
            <a href="#" class="btn-lihat">Lihat selengkapnya</a>
        </div>

        <hr class="agenda-divider">

        <!-- CARD GRID -->
        <div class="agenda-grid">
            <?php foreach ($agenda_list as $agenda): ?>
                <div class="agenda-card">

                    <!-- Gambar -->
                    <div class="agenda-card-img-wrap">
                        <div class="img-box">
                            <img src="<?= htmlspecialchars($agenda['img']) ?>"
                                alt="<?= htmlspecialchars($agenda['judul']) ?>">
                        </div>
                        <div class="img-line"></div>
                    </div>

                    <!-- Label & Judul -->
                    <span class="agenda-card-label"><?= htmlspecialchars($agenda['label']) ?></span>
                    <h3 class="agenda-card-judul"><?= htmlspecialchars($agenda['judul']) ?></h3>

                    <!-- Info List -->
                    <div class="agenda-info-list">

                        <!-- Tanggal -->
                        <div class="agenda-info-item">
                            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#483834">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <path
                                        d="M3 9H21M7 3V5M17 3V5M6 13H8M6 17H8M11 13H13M11 17H13M16 13H18M16 17H18M6.2 21H17.8C18.9201 21 19.4802 21 19.908 20.782C20.2843 20.5903 20.5903 20.2843 20.782 19.908C21 19.4802 21 18.9201 21 17.8V8.2C21 7.07989 21 6.51984 20.782 6.09202C20.5903 5.71569 20.2843 5.40973 19.908 5.21799C19.4802 5 18.9201 5 17.8 5H6.2C5.0799 5 4.51984 5 4.09202 5.21799C3.71569 5.40973 3.40973 5.71569 3.21799 6.09202C3 6.51984 3 7.07989 3 8.2V17.8C3 18.9201 3 19.4802 3.21799 19.908C3.40973 20.2843 3.71569 20.5903 4.09202 20.782C4.51984 21 5.07989 21 6.2 21Z"
                                        stroke="#483834" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    </path>
                                </g>
                            </svg>
                            <span class="agenda-info-text">
                                <?= htmlspecialchars($agenda['tanggal']) ?>
                            </span>
                        </div>

                        <!-- Lokasi -->
                        <div class="agenda-info-item">
                            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#483834">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <path
                                        d="M12 21C15.5 17.4 19 14.1764 19 10.2C19 6.22355 15.866 3 12 3C8.13401 3 5 6.22355 5 10.2C5 14.1764 8.5 17.4 12 21Z"
                                        stroke="#483834" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    </path>
                                    <path
                                        d="M12 12C13.1046 12 14 11.1046 14 10C14 8.89543 13.1046 8 12 8C10.8954 8 10 8.89543 10 10C10 11.1046 10.8954 12 12 12Z"
                                        stroke="#483834" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    </path>
                                </g>
                            </svg>
                            <span class="agenda-info-text">
                                <span class="venue-name"><?= htmlspecialchars($agenda['venue']) ?></span>
                                <?php if ($agenda['alamat']): ?>
                                    <span class="venue-address"><?= htmlspecialchars($agenda['alamat']) ?></span>
                                <?php endif; ?>
                            </span>
                        </div>

                        <!-- Jam (opsional) -->
                        <?php if ($agenda['jam']): ?>
                            <div class="agenda-info-item">
                                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#483834">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <path
                                            d="M12 17V12L9.5 13.5M21 12C21 16.9706 16.9706 21 12 21C7.02944 21 3 16.9706 3 12C3 7.02944 7.02944 3 12 3C16.9706 3 21 7.02944 21 12Z"
                                            stroke="#483834" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        </path>
                                    </g>
                                </svg>
                                <span class="agenda-info-text"><?= htmlspecialchars($agenda['jam']) ?></span>
                            </div>
                        <?php endif; ?>

                        <!-- Tiket -->
                        <div class="agenda-info-item">
                            <svg fill="#483834" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg"
                                xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 512 512" xml:space="preserve"
                                stroke="#483834">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <g>
                                        <g>
                                            <path
                                                d="M271.209,109.571V0h-30.417v109.571l-115.834,88.83V512h262.084V198.401L271.209,109.571z M271.209,219.774v-17.324 c4.813,4.231,7.86,10.427,7.86,17.324c0,12.72-10.348,23.068-23.068,23.068c-12.719,0-23.068-10.348-23.068-23.068 c0-6.898,3.047-13.093,7.86-17.324v17.324H271.209z M356.625,481.583h-201.25V213.406l85.417-65.502v20.602 c-22.104,6.569-38.277,27.062-38.277,51.271c0,29.492,23.994,53.486,53.486,53.486c29.492,0,53.486-23.993,53.486-53.486 c0-24.209-16.172-44.702-38.277-51.271v-20.602l85.416,65.502V481.583z">
                                            </path>
                                        </g>
                                    </g>
                                    <g>
                                        <g>
                                            <rect x="190.432" y="304.668" width="131.128" height="30.417"></rect>
                                        </g>
                                    </g>
                                    <g>
                                        <g>
                                            <rect x="190.432" y="355.364" width="131.128" height="30.417"></rect>
                                        </g>
                                    </g>
                                    <g>
                                        <g>
                                            <rect x="190.432" y="406.059" width="131.128" height="30.417"></rect>
                                        </g>
                                    </g>
                                </g>
                            </svg>
                            <span class="agenda-info-text"><?= htmlspecialchars($agenda['tiket']) ?></span>
                        </div>

                    </div>
                </div>
            <?php endforeach; ?>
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
                            <a href="#">Tentang Kami</a>
                            <a href="#">Hubungi Kami</a>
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