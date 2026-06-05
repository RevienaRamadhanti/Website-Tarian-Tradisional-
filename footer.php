<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Footer – Tarian Tradisional</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat+Alternates:wght@600&family=Poppins:wght@400;500&display=swap"
        rel="stylesheet">

    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background: #1a1209;
            display: flex;
            justify-content: center;
        }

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
            /* turunin dari 32px */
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