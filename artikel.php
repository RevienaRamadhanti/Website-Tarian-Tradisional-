<?php
require_once 'dashboard/koneksi.php';
$active_menu = 'artikel';

$filter_kategori = $_GET['kategori'] ?? '';
$where = $filter_kategori ? "WHERE kategori = '" . $koneksi->real_escape_string($filter_kategori) . "'" : "";
$result = $koneksi->query("SELECT * FROM artikel $where ORDER BY date DESC");

$kategori_list = ['Tradisi', 'Tokoh', 'Properti', 'Festival', 'Kesenian'];

$badge_colors = [
    'tradisi' => ['bg' => '#21A2D1', 'text' => '#fff'],
    'tokoh' => ['bg' => '#358839', 'text' => '#fff'],
    'properti' => ['bg' => '#21A2D1', 'text' => '#fff'],
    'festival' => ['bg' => '#FA955A', 'text' => '#fff'],
    'kesenian' => ['bg' => '#21A2D1', 'text' => '#fff'],
];
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Artikel – Tarian Tradisional</title>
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
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #F7F5F3;
            padding-top: 65px;
        }

        /* NAVBAR */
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

        .navbar-nav a:hover,
        .navbar-nav a.active {
            opacity: 0.75;
        }

        /* HERO */
        .hero {
            width: 100%;
            height: 100vh;
            background-image: url('images/cewek2.png');
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-search-form {
            display: flex;
            align-items: center;
            background: #FFFFFF;
            border-radius: 20px;
            overflow: hidden;
            width: 560px;
            height: 52px;
            padding: 0 6px 0 22px;
            gap: 10px;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.25);
        }

        .hero-search-form input {
            flex: 1;
            border: none;
            outline: none;
            background: transparent;
            font-family: 'Poppins', sans-serif;
            font-size: 15px;
            color: #333;
        }

        .hero-search-form input::placeholder {
            color: #AAAAAA;
        }

        .hero-search-form button {
            width: 40px;
            height: 40px;
            border-radius: 14px;
            border: none;
            background: #2D1E17;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: background 0.2s ease;
        }

        .hero-search-form button:hover {
            background: #483834;
        }

        /* FILTER BAR */
        .filter-bar {
            background: #fff;
            border-bottom: 1px solid #E5E0DC;
            padding: 0 80px;
            display: flex;
            align-items: center;
            gap: 8px;
            overflow-x: auto;
        }

        .filter-btn {
            padding: 16px 20px;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            font-weight: 500;
            color: #6B7280;
            background: none;
            border: none;
            border-bottom: 3px solid transparent;
            cursor: pointer;
            white-space: nowrap;
            text-decoration: none;
            display: inline-block;
            transition: color 0.2s, border-color 0.2s;
        }

        .filter-btn:hover {
            color: #2D1E17;
        }

        .filter-btn.active {
            color: #2D1E17;
            font-weight: 600;
            border-bottom-color: #796254;
        }

        /* MAIN CONTENT */
        .main {
            max-width: 1280px;
            margin: 0 auto;
            padding: 56px 80px 80px;
        }

        /* GRID */
        .artikel-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 32px;
        }

        /* CARD */
        .artikel-card {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            text-decoration: none;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        }

        .artikel-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.12);
        }

        .card-img-wrap {
            width: 100%;
            aspect-ratio: 4/3;
            overflow: hidden;
            position: relative;
        }

        .card-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.45s ease;
        }

        .artikel-card:hover .card-img-wrap img {
            transform: scale(1.07);
        }

        .card-img-placeholder {
            width: 100%;
            height: 100%;
            background: #E5E0DC;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card-img-placeholder svg {
            opacity: 0.35;
        }

        .card-color-bar {
            height: 5px;
            flex-shrink: 0;
        }

        .card-body {
            padding: 20px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .card-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            margin-bottom: 10px;
            align-self: flex-start;
        }

        .card-title {
            font-family: 'Montserrat Alternates', sans-serif;
            font-weight: 600;
            font-size: 16px;
            color: #2D1E17;
            line-height: 1.45;
            flex: 1;
            margin-bottom: 14px;
        }

        .card-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 12px;
            color: #9CA3AF;
        }

        .card-meta-author {
            font-weight: 500;
            color: #6B7280;
        }

        /* EMPTY STATE */
        .empty-state {
            text-align: center;
            padding: 80px 0;
            grid-column: 1 / -1;
        }

        .empty-state p {
            font-size: 16px;
            color: #9CA3AF;
            margin-top: 16px;
        }

        /* EMPTY SEARCH */
        .empty-search {
            grid-column: 1 / -1;
            text-align: center;
            padding: 60px 0;
            display: none;
        }

        .empty-search p {
            font-size: 16px;
            color: #9CA3AF;
            margin-top: 12px;
        }

        /* FOOTER */
        .footer {
            width: 100%;
            background-color: #2D1E17;
            padding: 40px 60px 0;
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
        }

        .footer-brand-name {
            font-family: 'Montserrat Alternates', sans-serif;
            font-weight: 600;
            font-size: 20px;
            color: #fff;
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
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background 0.2s;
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

        .line-white { background: #C4C4C4; }
        .line-orange { background: #FA955A; }
        .line-blue { background: #21A2D1; }
        .line-green { background: #358839; }

        .col-title {
            font-family: 'Poppins', sans-serif;
            font-weight: 500;
            font-size: 16px;
            color: #fff;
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
            transition: color 0.2s;
        }

        .col-links a:hover {
            color: #fff;
        }

        .footer-divider {
            width: 100%;
            height: 1px;
            background: rgba(255, 255, 255, 0.2);
            margin: 24px auto 0;
        }

        .footer-bottom {
            width: 100%;
            display: flex;
            align-items: center;
            padding: 14px 0 16px;
        }

        .footer-copy {
            font-family: 'Poppins', sans-serif;
            font-weight: 400;
            font-size: 13px;
            color: #fff;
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
            <a href="index.php">Beranda</a>
            <a href="artikel.php" class="active">Artikel</a>
            <a href="halamantokoh.php">Tokoh</a>
        </div>
    </nav>

    <!-- HERO -->
    <div class="hero">
        <div class="hero-search-form">
            <input type="text" id="searchInput" placeholder="Cari tari, artikel, tokoh...">
            <button type="button" onclick="scrollToGrid()">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5"
                    stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8" />
                    <line x1="21" y1="21" x2="16.65" y2="16.65" />
                </svg>
            </button>
        </div>
    </div>

    <!-- FILTER BAR -->
    <div class="filter-bar">
        <a href="artikel.php" class="filter-btn <?= !$filter_kategori ? 'active' : '' ?>">Semua</a>
        <?php foreach ($kategori_list as $kat): ?>
            <a href="artikel.php?kategori=<?= urlencode($kat) ?>"
                class="filter-btn <?= $filter_kategori === $kat ? 'active' : '' ?>">
                <?= htmlspecialchars($kat) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- ARTIKEL GRID -->
    <div class="main" id="artikelGrid">
        <div class="artikel-grid">
            <?php
            $has_data = false;
            while ($row = $result->fetch_assoc()):
                $has_data = true;
                $kat_key = strtolower($row['kategori'] ?? 'umum');
                $color = $badge_colors[$kat_key] ?? ['bg' => '#C4C4C4', 'text' => '#fff'];
                $tanggal = date('d M Y', strtotime($row['date']));
                ?>
                <a href="detail_artikel.php?id=<?= $row['id'] ?>"
                   class="artikel-card"
                   data-title="<?= strtolower(htmlspecialchars($row['title'])) ?>"
                   data-kategori="<?= strtolower(htmlspecialchars($row['kategori'] ?? '')) ?>">
                    <div class="card-img-wrap">
                        <?php if (!empty($row['image'])): ?>
                            <img src="dashboard/upload/<?= htmlspecialchars($row['image']) ?>"
                                alt="<?= htmlspecialchars($row['title']) ?>">
                        <?php else: ?>
                            <div class="card-img-placeholder">
                                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#9CA3AF"
                                    stroke-width="1.5">
                                    <rect x="3" y="3" width="18" height="18" rx="2" />
                                    <circle cx="8.5" cy="8.5" r="1.5" />
                                    <polyline points="21 15 16 10 5 21" />
                                </svg>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="card-color-bar" style="background:<?= $color['bg'] ?>"></div>
                    <div class="card-body">
                        <span class="card-badge"
                            style="background:<?= $color['bg'] ?>; color:<?= $color['text'] ?>">
                            <?= htmlspecialchars($row['kategori'] ?? '-') ?>
                        </span>
                        <p class="card-title"><?= htmlspecialchars($row['title']) ?></p>
                        <div class="card-meta">
                            <span class="card-meta-author"><?= htmlspecialchars($row['author']) ?></span>
                            <span><?= $tanggal ?></span>
                        </div>
                    </div>
                </a>
            <?php endwhile; ?>

            <?php if (!$has_data): ?>
                <div class="empty-state">
                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#D1D5DB" stroke-width="1.5">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                        <polyline points="14 2 14 8 20 8" />
                    </svg>
                    <p>Belum ada artikel untuk kategori ini.</p>
                </div>
            <?php endif; ?>

            <!-- Pesan tidak ada hasil search -->
            <div class="empty-search" id="emptySearch">
                <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#D1D5DB" stroke-width="1.5">
                    <circle cx="11" cy="11" r="8" />
                    <line x1="21" y1="21" x2="16.65" y2="16.65" />
                </svg>
                <p>Tidak ada artikel yang cocok.</p>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="footer-top">
            <div class="footer-brand">
                <div class="footer-brand-logo">
                    <img src="images/logoweb.png" alt="Logo">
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

    <script>
        // Navbar hide on scroll
        let lastScrollY = window.scrollY;
        const navbar = document.querySelector('.navbar');
        window.addEventListener('scroll', () => {
            navbar.style.top = (window.scrollY > lastScrollY && window.scrollY > 80) ? '-80px' : '0';
            lastScrollY = window.scrollY;
        });

        // Scroll ke grid saat klik tombol search
        function scrollToGrid() {
            document.getElementById('artikelGrid').scrollIntoView({ behavior: 'smooth' });
        }

        // Live search — filter kartu saat mengetik
        const searchInput = document.getElementById('searchInput');
        const emptySearch = document.getElementById('emptySearch');

        searchInput.addEventListener('input', function () {
            const keyword = this.value.toLowerCase().trim();
            const cards = document.querySelectorAll('.artikel-card');
            let ada = false;

            cards.forEach(card => {
                const title = card.dataset.title || '';
                const kategori = card.dataset.kategori || '';
                const match = keyword === '' || title.includes(keyword) || kategori.includes(keyword);
                card.style.display = match ? '' : 'none';
                if (match) ada = true;
            });

            emptySearch.style.display = ada ? 'none' : 'block';

            // Kalau user mulai mengetik, scroll ke grid otomatis
            if (keyword.length === 1) {
                document.getElementById('artikelGrid').scrollIntoView({ behavior: 'smooth' });
            }
        });

        // Tekan Enter juga scroll ke grid
        searchInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                document.getElementById('artikelGrid').scrollIntoView({ behavior: 'smooth' });
            }
        });
    </script>
</body>

</html>