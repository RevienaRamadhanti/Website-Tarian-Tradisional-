<?php
require_once 'dashboard/koneksi.php';
$active_menu = 'artikel';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if (!$id) {
    header('Location: artikel.php');
    exit;
}

$row = $koneksi->query("SELECT * FROM artikel WHERE id=$id")->fetch_assoc();
if (!$row) {
    header('Location: artikel.php');
    exit;
}

// Update view_count
$koneksi->query("UPDATE artikel SET view_count = view_count + 1 WHERE id=$id");

// Artikel lainnya (rekomendasi)
$kat = $koneksi->real_escape_string($row['kategori']);
$rekomendasi = $koneksi->query("SELECT * FROM artikel WHERE id != $id ORDER BY date DESC LIMIT 4");

$badge_colors = [
    'tradisi' => ['bg' => '#21A2D1', 'text' => '#fff'],
    'tokoh' => ['bg' => '#358839', 'text' => '#fff'],
    'properti' => ['bg' => '#21A2D1', 'text' => '#fff'],
    'festival' => ['bg' => '#FA955A', 'text' => '#fff'],
    'kesenian' => ['bg' => '#21A2D1', 'text' => '#fff'],
    'umum' => ['bg' => '#6B7280', 'text' => '#fff'],
];
$kat_key = strtolower($row['kategori'] ?? 'umum');
$color = $badge_colors[$kat_key] ?? $badge_colors['umum'];
$tanggal = date('d F Y', strtotime($row['date']));
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= htmlspecialchars($row['title']) ?> – Tarian Tradisional</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat+Alternates:wght@500;600&family=Poppins:wght@400;500;600&family=Lora:ital,wght@0,400;0,600;1,400&display=swap"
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
            background: #F7F5F3;
            padding-top: 67px;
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

        .navbar-nav a:hover {
            opacity: 0.75;
        }

        /* BREADCRUMB */
        .breadcrumb {
            background: #fff;
            border-bottom: 1px solid #E5E0DC;
            padding: 14px 80px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: #9CA3AF;
        }

        .breadcrumb a {
            color: #6B7280;
            text-decoration: none;
        }

        .breadcrumb a:hover {
            color: #2D1E17;
        }

        .breadcrumb-sep {
            color: #D1D5DB;
        }

        .breadcrumb-current {
            color: #2D1E17;
            font-weight: 500;
        }

        /* HERO IMAGE */
        .hero-img {
            width: 100%;
            height: 100%;
            overflow: hidden;
            position: relative;
        }

        .hero-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .hero-img-placeholder {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #2D1E17 0%, #483834 100%);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-img-placeholder svg {
            opacity: 0.2;
        }

        /* ARTICLE WRAP */
        .article-wrap {
            max-width: 800px;
            margin: 0 auto;
            padding: 56px 40px 80px;
        }

        /* BADGE */
        .article-badge {
            display: inline-block;
            padding: 5px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        /* TITLE */
        .article-title {
            font-family: 'Montserrat Alternates', sans-serif;
            font-weight: 600;
            font-size: 36px;
            color: #2D1E17;
            line-height: 1.3;
            margin-bottom: 20px;
        }

        /* META */
        .article-meta {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 16px 0;
            border-top: 1px solid #E5E0DC;
            border-bottom: 1px solid #E5E0DC;
            margin-bottom: 40px;
        }

        .meta-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #2D1E17;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Montserrat Alternates', sans-serif;
            font-weight: 600;
            font-size: 16px;
            color: #fff;
            flex-shrink: 0;
        }

        .meta-info {
            flex: 1;
        }

        .meta-author {
            font-weight: 600;
            font-size: 14px;
            color: #2D1E17;
        }

        .meta-date {
            font-size: 12px;
            color: #9CA3AF;
            margin-top: 2px;
        }

        .meta-views {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            color: #9CA3AF;
        }

        /* CONTENT */
        .article-content {
            font-family: 'Poppins', sans-serif;
            font-size: 18px;
            line-height: 1.9;
            color: #374151;
            white-space: pre-line;
        }

        /* DIVIDER */
        .article-divider {
            width: 100%;
            height: 1px;
            background: #E5E0DC;
            margin: 60px 0;
        }

        /* REKOMENDASI */
        .rekomendasi-section {
            background: #EFEFEF;
            padding: 56px 80px;
        }

        .rekomendasi-title {
            font-family: 'Montserrat Alternates', sans-serif;
            font-weight: 600;
            font-size: 26px;
            color: #424141;
            margin-bottom: 28px;
        }

        .rekomendasi-grid {
            display: flex;
            gap: 24px;
        }

        .rek-card {
            flex: 1;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            text-decoration: none;
            transition: transform 0.3s, box-shadow 0.3s;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            display: flex;
            flex-direction: column;
        }

        .rek-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 28px rgba(0, 0, 0, 0.1);
        }

        .rek-img {
            width: 100%;
            aspect-ratio: 4/3;
            overflow: hidden;
        }

        .rek-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.4s;
        }

        .rek-card:hover .rek-img img {
            transform: scale(1.07);
        }

        .rek-img-placeholder {
            width: 100%;
            height: 100%;
            background: #E5E0DC;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .rek-color-bar {
            height: 4px;
        }

        .rek-body {
            padding: 16px;
            flex: 1;
        }

        .rek-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .rek-title {
            font-family: 'Montserrat Alternates', sans-serif;
            font-weight: 600;
            font-size: 14px;
            color: #2D1E17;
            line-height: 1.45;
            margin-bottom: 8px;
        }

        .rek-date {
            font-size: 11px;
            color: #9CA3AF;
        }

        /* BACK BUTTON */
        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 14px;
            color: #2D1E17;
            text-decoration: none;
            padding: 10px 20px;
            border: 2px solid #2D1E17;
            border-radius: 8px;
            margin-top: 40px;
            transition: background 0.2s, color 0.2s;
        }

        .back-btn:hover {
            background: #2D1E17;
            color: #fff;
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

        /* MARKDOWN CONTENT STYLING */
        .article-content h2 {
            font-family: 'poppins', sans-serif;
            font-weight: 600;
            font-size: 28px;
            color: rgb(45, 30, 23);
            margin: 8px 0 8px;
            line-height: 1.3;
        }

        .article-content h3 {
            font-family: 'Montserrat Alternates', sans-serif;
            font-weight: 600;
            font-size: 20px;
            color: #374151;
            margin: 12px 0 12px;
        }

        .article-content p {
            margin-bottom: 24px;
        }

        .article-content strong {
            font-weight: 600;
            color: #2D1E17;
        }

        .article-content em {
            font-style: italic;
            color: #4B5563;
        }

        .article-content hr {
            border: none;
            border-top: 1px solid #E5E0DC;
            margin: 40px 0;
        }

        .article-content blockquote {
            border-left: 4px solid #FA955A;
            margin: 32px 0;
            padding: 16px 24px;
            background: #FFF8F5;
            border-radius: 0 8px 8px 0;
            font-style: italic;
            color: #80776b;

        }

        .article-content blockquote.tokoh {
            background: #f5fff5;
            border-left: 4px solid #358839;
        }

        .article-content blockquote.properti {
            background: #f5fff5;
            border-left: 4px solid #21A2D1;
        }

        .article-content blockquote.kesenian {
            background: #f5fff5;
            border-left: 4px solid #21A2D1;
        }

        .article-content blockquote.festival {
            background: #f5fff5;
            border-left: 4px solid #FA955A;
        }

        .article-content blockquote.tradisi {
            background: #f5fff5;
            border-left: 4px solid #21A2D1;
        }

        .article-content blockquote p {
            margin: 0;
        }

        .article-content ul,
        .article-content ol {
            padding-left: 24px;
            margin-bottom: 24px;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .article-content li {
            line-height: 1.8;
        }

        .article-content hr {
            margin-block: 1rem;
        }

        .article-content a {
            color: #FA955A;
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        .article-content a:hover {
            color: #2D1E17;
        }

        .article-content img {
            border-radius: 20px;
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

    <!-- BREADCRUMB -->
    <div class="breadcrumb">
        <a href="index.php">Beranda</a>
        <span class="breadcrumb-sep">›</span>
        <a href="artikel.php">Artikel</a>
        <span class="breadcrumb-sep">›</span>
        <span class="breadcrumb-current"><?= htmlspecialchars($row['title']) ?></span>
    </div>

    <!-- HERO IMAGE -->
    <div class="hero-img">
        <?php if (!empty($row['image'])): ?>
            <img src="dashboard/upload/<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['title']) ?>">
        <?php else: ?>
            <div class="hero-img-placeholder">
                <svg width="96" height="96" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1">
                    <rect x="3" y="3" width="18" height="18" rx="2" />
                    <circle cx="8.5" cy="8.5" r="1.5" />
                    <polyline points="21 15 16 10 5 21" />
                </svg>
            </div>
        <?php endif; ?>
    </div>

    <!-- ARTICLE -->
    <div class="article-wrap">

        <span class="article-badge" style="background:<?= $color['bg'] ?>; color:<?= $color['text'] ?>">
            <?= htmlspecialchars($row['kategori'] ?? '-') ?>
        </span>

        <h1 class="article-title"><?= htmlspecialchars($row['title']) ?></h1>

        <div class="article-meta">
            <div class="meta-avatar"><?= strtoupper(substr($row['author'], 0, 1)) ?></div>
            <div class="meta-info">
                <div class="meta-author"><?= htmlspecialchars($row['author']) ?></div>
                <div class="meta-date"><?= $tanggal ?></div>
            </div>
            <div class="meta-views">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                    <circle cx="12" cy="12" r="3" />
                </svg>
                <?= number_format($row['view_count'] ?? 0) ?> kali dilihat
            </div>
        </div>

        <div class="article-content"></div>

        <a href="artikel.php" class="back-btn">
            ← Kembali ke Artikel
        </a>
    </div>

    <!-- REKOMENDASI -->
    <?php
    $rek_rows = [];
    while ($r = $rekomendasi->fetch_assoc())
        $rek_rows[] = $r;
    if (!empty($rek_rows)):
        ?>
        <div class="rekomendasi-section">
            <p class="rekomendasi-title">Artikel Terkait</p>
            <div class="rekomendasi-grid">
                <?php foreach ($rek_rows as $r):
                    $rk = strtolower($r['kategori'] ?? 'umum');
                    $rc = $badge_colors[$rk] ?? $badge_colors['umum'];
                    ?>
                    <a href="detail_artikel.php?id=<?= $r['id'] ?>" class="rek-card">
                        <div class="rek-img">
                            <?php if (!empty($r['image'])): ?>
                                <img src="dashboard/upload/<?= htmlspecialchars($r['image']) ?>"
                                    alt="<?= htmlspecialchars($r['title']) ?>">
                            <?php else: ?>
                                <div class="rek-img-placeholder">
                                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#9CA3AF" stroke-width="1.5">
                                        <rect x="3" y="3" width="18" height="18" rx="2" />
                                        <circle cx="8.5" cy="8.5" r="1.5" />
                                        <polyline points="21 15 16 10 5 21" />
                                    </svg>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="rek-color-bar" style="background:<?= $rc['bg'] ?>"></div>
                        <div class="rek-body">
                            <span class="rek-badge" style="background:<?= $rc['bg'] ?>; color:<?= $rc['text'] ?>" id="kategori">
                                <?= htmlspecialchars($r['kategori']) ?>
                            </span>
                            <p class="rek-title"><?= htmlspecialchars($r['title']) ?></p>
                            <p class="rek-date"><?= date('d M Y', strtotime($r['date'])) ?></p>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>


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

<script type="module">
    import { marked } from "https://cdn.jsdelivr.net/npm/marked/lib/marked.esm.js";
    let lastScrollY = window.scrollY;
    const navbar = document.querySelector('.navbar');
    window.addEventListener('scroll', () => {
        navbar.style.top = (window.scrollY > lastScrollY && window.scrollY > 80) ? '-80px' : '0';
        lastScrollY = window.scrollY;
    });
    const content = <?= json_encode($row['content']) ?>;
    const kategori = <?= json_encode(strtolower($row['kategori'] ?? '')) ?>;

    const contentArtikel = document.querySelector('.article-content');
    contentArtikel.innerHTML = marked.parse(content);

    const blockQuotes = contentArtikel.querySelectorAll("blockquote");
    if (blockQuotes) {
        blockQuotes.forEach(block => {
            block.classList.add(kategori);
        });
    }
</script>
</body>

</html>