<?php
require_once 'dashboard/koneksi.php';

$active_menu = 'beranda';

$tari_list = [
    ['nama' => 'Tari Kecak', 'img' => 'images/tarikecak.webp'],
    ['nama' => 'Tari Gambyong', 'img' => 'images/tarigambyong.jpg'],
    ['nama' => 'Tari Saman', 'img' => 'images/tarisaman.jpg'],
    ['nama' => 'Tari Piring', 'img' => 'images/taripiring.jpg'],
    ['nama' => 'Tari Jaipong', 'img' => 'images/tarijaipong.jpg'],
    ['nama' => 'Tari Pendet', 'img' => 'images/taripendet.jpg'],
];

// ── Mengambil Tari Populer dengan kategori Kesenian dan view_count > 10000 ──
$q_tari_populer = $koneksi->query("SELECT id, title, image FROM artikel WHERE kategori = 'Kesenian' AND view_count > 10000 ORDER BY view_count DESC LIMIT 6");
$tari_list = [];
if ($q_tari_populer) {
    while ($r = $q_tari_populer->fetch_assoc()) {
        $tari_list[] = $r;
    }
}
// ── Tokoh utama (1 artikel, kategori Tokoh, paling banyak dilihat) ──
$q_tokoh_utama = $koneksi->query("SELECT id, title, content, image FROM artikel WHERE kategori = 'Tokoh' ORDER BY view_count DESC LIMIT 1");
$tokoh_utama = $q_tokoh_utama ? $q_tokoh_utama->fetch_assoc() : null;

// ── Tokoh grid (4 artikel Tokoh berikutnya) ──
$exclude_tokoh = $tokoh_utama ? (int) $tokoh_utama['id'] : 0;
$q_tokoh_grid = $koneksi->query("SELECT id, title, image FROM artikel WHERE kategori = 'Tokoh' AND id != $exclude_tokoh ORDER BY view_count DESC LIMIT 4");
$tokoh_grid = [];
if ($q_tokoh_grid) {
    while ($r = $q_tokoh_grid->fetch_assoc())
        $tokoh_grid[] = $r;
}

// ── Pustaka utama (1 artikel Kesenian, paling banyak dilihat) ──
$q_pustaka_utama = $koneksi->query("SELECT id, title, content, image FROM artikel WHERE kategori = 'Kesenian' AND id = 65 ORDER BY view_count DESC LIMIT 1");
$pustaka_utama = $q_pustaka_utama ? $q_pustaka_utama->fetch_assoc() : null;

// ── Pustaka grid (4 artikel Properti terbaru) ──
$q_pustaka_grid = $koneksi->query("SELECT id, title, image FROM artikel WHERE kategori = 'Properti' ORDER BY date DESC LIMIT 4");
$pustaka_grid = [];
if ($q_pustaka_grid) {
    while ($r = $q_pustaka_grid->fetch_assoc())
        $pustaka_grid[] = $r;
}

// ── Agenda Festival (1 artikel Festival) ──
$q_festival = $koneksi->query("SELECT id, title FROM artikel WHERE kategori = 'Festival' ORDER BY date DESC LIMIT 1");
$festival = $q_festival ? $q_festival->fetch_assoc() : null;

// ── Agenda Kesenian ──
$exclude_kesenian = $pustaka_utama ? (int) $pustaka_utama['id'] : 0;
$q_kesenian = $koneksi->query("SELECT id, title, content, image FROM artikel WHERE kategori = 'Kesenian' AND id = 45 ORDER BY date DESC LIMIT 1");
$kesenian = $q_kesenian ? $q_kesenian->fetch_assoc() : null;
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tarian Tradisional</title>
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
            max-width: 100%;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #1C1005;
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

        /* ===== HERO ===== */
        .hero {
            width: 100%;
            position: relative;
            overflow: hidden;
            background: #2a1f14;
        }

        .hero img {
            width: 100%;
            display: block;
            object-fit: cover;
        }

        .hero-placeholder {
            width: 100%;
            height: 645px;
            background: #3a2a1a;
            display: flex;
            align-items: center;
            justify-content: center;
            color: rgba(255, 255, 255, 0.2);
            font-size: 18px;
        }

        /* Gradient gelap bawah hero */
        .hero-gradient {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 55%;
            background: linear-gradient(to top, rgba(28, 16, 5, 0.70) 0%, transparent 100%);
            pointer-events: none;
        }

        /* Overlay teks hero */
        .hero-overlay {
            position: absolute;
            bottom: 60px;
            left: 80px;
            z-index: 2;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .hero-overlay-label {
            font-family: 'Poppins', sans-serif;
            font-weight: 500;
            font-size: 14px;
            color: rgba(255, 255, 255, 0.80);
            letter-spacing: 2.5px;
            text-transform: uppercase;
        }

        .hero-overlay-title {
            font-family: 'Montserrat Alternates', sans-serif;
            font-weight: 600;
            font-size: 48px;
            color: #FFFFFF;
            line-height: 1.2;
            text-shadow: 0 2px 24px rgba(0, 0, 0, 0.35);
        }

        .hero-overlay-btn {
            margin-top: 10px;
            width: fit-content;
            padding: 12px 28px;
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1.5px solid rgba(255, 255, 255, 0.45);
            border-radius: 24px;
            font-family: 'Poppins', sans-serif;
            font-weight: 500;
            font-size: 14px;
            color: #FFFFFF;
            text-decoration: none;
            transition: background 0.25s ease, border-color 0.25s ease;
        }

        .hero-overlay-btn:hover {
            background: rgba(255, 255, 255, 0.22);
            border-color: rgba(255, 255, 255, 0.70);
        }

        /* ===== SECTION 2 — TOP 6 TARI ===== */
        .section-top5 {
            width: 100%;
            height: 100%;
            background-color: #1C1005;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 60px 80px 50px 80px;
        }

        .sec-title {
            font-family: 'Montserrat Alternates', sans-serif;
            font-weight: 600;
            font-size: 28px;
            color: #FFFFFF;
            text-align: center;
            margin-bottom: 24px;
        }

        .sec-desc {
            font-family: 'Poppins', sans-serif;
            font-weight: 500;
            font-size: 16px;
            color: #FFFAF0;
            text-align: center;
            line-height: 1.7;
            max-width: 100%;
            margin-bottom: 5rem;
        }

        .tari-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            width: 100%;
            max-width: 960px;
            margin: 0 auto;
        }

        .tari-card {
            position: relative;
            border-radius: 10px;
            overflow: hidden;
            aspect-ratio: 1/1;
            cursor: pointer;
            background: #3a2a1a;
        }

        .tari-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.45s ease;
        }

        .tari-card:hover img {
            transform: scale(1.08);
        }

        .tari-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(28, 16, 5, 0.80) 0%, rgba(28, 16, 5, 0.10) 50%, transparent 100%);
            display: flex;
            align-items: flex-end;
            padding: 20px 18px;
        }

        .tari-name {
            font-family: 'Montserrat Alternates', sans-serif;
            font-weight: 600;
            font-size: 20px;
            color: #FFFAF0;
            line-height: 1.2;
            transform: translateY(5px);
            transition: transform 0.35s ease;
        }

        .tari-card:hover .tari-name {
            transform: translateY(0);
        }

        .sec-footer {
            font-family: 'Poppins', sans-serif;
            font-weight: 500;
            font-size: 16px;
            color: #FFFAF0;
            text-align: center;
            line-height: 1.7;
            max-width: 100%;
            margin-top: 5rem;
        }

        /* ===== SECTION 3 — TOKOH ===== */
        .section-tokoh {
            width: 100%;
            background-color: #FFFFFF;
            margin: 0 auto;
            padding: 60px 80px 80px 80px;
            display: flex;
            flex-direction: column;
        }

        .tokoh-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }

        .tokoh-header-title {
            font-family: 'Montserrat Alternates', sans-serif;
            font-weight: 600;
            font-size: 30px;
            color: #358839;
        }

        .btn-lihat {
            width: 235px;
            height: 46px;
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

        .btn-lihat:hover {
            background: #483834;
            color: #FFFAF0;
        }

        .tokoh-divider {
            width: 100%;
            height: 1px;
            background-color: #C4C4C4;
            opacity: 0.8;
            margin: 0 auto 48px auto;
            border: none;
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
            overflow: hidden;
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
            width: 596px;
            height: 8px;
            background-color: #358839;
            flex-shrink: 0;
        }

        .tokoh-grid {
            display: flex;
            gap: 16px;
            justify-content: space-between;
            margin-bottom: 64px;
            margin-top: 24px;
        }

        .tokoh-card-link {
            text-decoration: none;
            display: block;
            width: 100%;
        }

        .tokoh-card {
            width: 100%;
            display: flex;
            flex-direction: column;
            cursor: pointer;
        }

        .tokoh-card-img-wrap {
            width: 100%;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .tokoh-card-img-wrap .img-box {
            width: 100%;
            aspect-ratio: 1/1;
            overflow: hidden;
        }

        .tokoh-card-img-wrap .img-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
            display: block;
        }

        .tokoh-card-link:hover .tokoh-card-img-wrap .img-box img {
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

        .tokoh-quote {
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
            padding-top: 16px;
        }

        .tokoh-quote-text {
            font-family: 'Montserrat Alternates', sans-serif;
            font-weight: 600;
            font-size: 32px;
            color: #483834;
            text-align: center;
            line-height: 1.4;
        }

        .tokoh-quote-author {
            font-family: 'Poppins', sans-serif;
            font-weight: 500;
            font-size: 20px;
            color: #483834;
            text-align: center;
        }

        /* ===== SECTION 4 — PUSTAKA INDONESIA ===== */
        .section-pustaka {
            width: 100%;
            background-color: #1C1005;
            margin: 0 auto;
            padding: 60px 80px 80px 80px;
            display: flex;
            flex-direction: column;
        }

        .pustaka-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }

        .pustaka-header-title {
            font-family: 'Montserrat Alternates', sans-serif;
            font-weight: 600;
            font-size: 30px;
            color: #21A2D1;
        }

        .btn-lihat-pustaka {
            width: 235px;
            height: 46px;
            border: 1.5px solid #FFFAF0;
            border-radius: 20px;
            background: transparent;
            font-family: 'Poppins', sans-serif;
            font-weight: 500;
            font-size: 14px;
            color: #FFFAF0;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: background 0.2s ease, color 0.2s ease;
            flex-shrink: 0;
        }

        .btn-lihat-pustaka:hover {
            background: #FFFAF0;
            color: #1C1005;
        }

        .pustaka-divider {
            width: 100%;
            height: 1px;
            background-color: #FFFAF0;
            opacity: 0.8;
            margin: 0 auto 48px auto;
            border: none;
        }

        .pustaka-main {
            display: flex;
            align-items: flex-start;
            gap: 60px;
            margin-bottom: 56px;
        }

        .pustaka-main-left {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 12px;
            padding-top: 8px;
        }

        .pustaka-label {
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 18px;
            color: #21A2D1;
        }

        .pustaka-main-title {
            font-family: 'Montserrat Alternates', sans-serif;
            font-weight: 600;
            font-size: 30px;
            color: #FFFFFF;
            line-height: 1.3;
        }

        .pustaka-main-desc {
            font-family: 'Poppins', sans-serif;
            font-weight: 400;
            font-size: 16px;
            color: #FFFFFF;
            line-height: 1.7;
        }

        .pustaka-main-img-wrap {
            flex-shrink: 0;
            width: 602px;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            cursor: pointer;
        }

        .pustaka-main-img-wrap .img-box {
            width: 602px;
            height: 397px;
            overflow: hidden;
        }

        .pustaka-main-img-wrap .img-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
            display: block;
        }

        .pustaka-main-img-wrap:hover .img-box img {
            transform: scale(1.07);
        }

        .pustaka-main-img-wrap .img-line {
            width: 602px;
            height: 8px;
            background-color: #21A2D1;
            flex-shrink: 0;
        }

        .pustaka-grid {
            display: grid;
            gap: 16px;
            grid-template-columns: repeat(4, 1fr);
            width: 100%;
            margin-bottom: 64px;
        }

        .pustaka-card {
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            cursor: pointer;
        }

        .pustaka-card-img-wrap {
            width: 100%;
            aspect-ratio: 1/1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .pustaka-card-img-wrap .img-box {
            width: 100%;
            aspect-ratio: 1/1;
            overflow: hidden;
        }

        .pustaka-card-img-wrap .img-box img {
            width: 100%;
            aspect-ratio: 1/1;
            object-fit: cover;
            transition: transform 0.4s ease;
            display: block;
        }

        .pustaka-card:hover .pustaka-card-img-wrap .img-box img {
            transform: scale(1.07);
        }

        .pustaka-card-img-wrap .img-line {
            width: 100%;
            height: 8px;
            background-color: #21A2D1;
            flex-shrink: 0;
        }

        .pustaka-card-label {
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 16px;
            color: #21A2D1;
            margin-top: 20px;
            margin-bottom: 6px;
        }

        .pustaka-card-name {
            font-family: 'Poppins', sans-serif;
            font-weight: 400;
            font-size: 14px;
            color: #FFFFFF;
            line-height: 1.5;
        }

        /* ===== SECTION — AGENDA BUDAYA ===== */
        .section-agenda {
            width: 100%;
            background-color: #FFFFFF;
            margin: 0 auto;
            padding: 60px 80px 80px 80px;
            display: flex;
            flex-direction: column;
        }

        .agenda-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }

        .agenda-header-title {
            font-family: 'Montserrat Alternates', sans-serif;
            font-weight: 600;
            font-size: 30px;
            color: #FA955A;
        }

        .btn-lihat-agenda {
            width: 235px;
            height: 46px;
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

        .btn-lihat-agenda:hover {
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

        .agenda-festival {
            display: flex;
            align-items: flex-start;
            gap: 60px;
            margin-bottom: 56px;
        }

        .agenda-festival-left {
            flex: 1;
            display: flex;
            flex-direction: column;
            padding-top: 8px;
        }

        .agenda-festival-tag {
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 18px;
            color: #FA955A;
            margin-bottom: 10px;
        }

        .agenda-festival-title {
            font-family: 'Montserrat Alternates', sans-serif;
            font-weight: 600;
            font-size: 30px;
            color: #483834;
            line-height: 1.3;
            margin-bottom: 28px;
        }

        .agenda-info-list {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .agenda-info-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .agenda-info-item svg {
            width: 28px;
            height: 28px;
            flex-shrink: 0;
            stroke: #483834;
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

        .agenda-info-text .venue-address {
            display: block;
            font-size: 14px;
            color: #757575;
        }

        .agenda-festival-img-wrap {
            flex-shrink: 0;
            width: 377.69px;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            cursor: pointer;
        }

        .agenda-festival-img-wrap .img-box {
            width: 377.69px;
            height: 491px;
            overflow: hidden;
        }

        .agenda-festival-img-wrap .img-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
            display: block;
        }

        .agenda-festival-img-wrap:hover .img-box img {
            transform: scale(1.07);
        }

        .agenda-festival-img-wrap .img-line {
            width: 377.69px;
            height: 8px;
            background-color: #FA955A;
            flex-shrink: 0;
        }

        .agenda-kesenian {
            display: flex;
            align-items: flex-start;
            gap: 60px;
        }

        .agenda-kesenian-img-link {
            text-decoration: none;
            flex-shrink: 0;
            display: block;
        }

        .agenda-kesenian-img-wrap {
            width: 510.82px;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            cursor: pointer;
        }

        .agenda-kesenian-img-wrap .img-box {
            width: 510.82px;
            height: 340.52px;
            overflow: hidden;
        }

        .agenda-kesenian-img-wrap .img-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
            display: block;
        }

        .agenda-kesenian-img-link:hover .agenda-kesenian-img-wrap .img-box img {
            transform: scale(1.07);
        }

        .agenda-kesenian-img-wrap .img-line {
            width: 510.82px;
            height: 8px;
            background-color: #21A2D1;
            flex-shrink: 0;
        }

        .agenda-kesenian-right {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 12px;
            padding-top: 8px;
        }

        .agenda-kesenian-tag {
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 18px;
            color: #21A2D1;
            margin-bottom: 2px;
        }

        .agenda-kesenian-title {
            font-family: 'Montserrat Alternates', sans-serif;
            font-weight: 600;
            font-size: 30px;
            color: #483834;
            line-height: 1.3;
        }

        .agenda-kesenian-desc {
            font-family: 'Poppins', sans-serif;
            font-weight: 400;
            font-size: 14px;
            color: #483834;
            line-height: 1.7;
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
            width: 100%;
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

    <!-- HERO -->
    <div class="hero">
        <img src="images/gambartariberanda.png" alt="Hero Banner"
            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
        <div class="hero-placeholder" style="display:none;"></div>

        <!-- Gradient bawah -->
        <div class="hero-gradient"></div>

        <!-- Overlay teks -->
        <div class="hero-overlay">
            <span class="hero-overlay-label">Warisan Budaya Indonesia</span>
            <h1 class="hero-overlay-title">Mengenal Tarian<br>Tradisional Nusantara</h1>
            <a href="#section-top5" class="hero-overlay-btn">Jelajahi Sekarang</a>
        </div>
    </div>

    <!-- SECTION 2 — TOP 6 TARI -->
    <section class="section-top5" id="section-top5">
        <h2 class="sec-title">Top 6 Tari Paling Populer Di Indonesia</h2>
        <p class="sec-desc">
            Tarian tradisional tidak hanya sekadar pertunjukan seni, tetapi juga cerminan identitas dan sejarah
            daerah.<br>
            Mari kenali enam tarian tradisional terbaik yang menjadi kebanggaan budaya Indonesia.
        </p>

        <div class="tari-grid">
            <?php foreach ($tari_list as $tari): ?>
                <a href="detail_artikel.php?id=<?= $tari['id'] ?>" style="text-decoration: none; display: block;">
                    <div class="tari-card">
                        <img src="dashboard/upload/<?= htmlspecialchars($tari['image']) ?>"
                            alt="<?= htmlspecialchars($tari['title']) ?>" onerror="this.src='images/placeholder.png'">
                        <div class="tari-overlay">
                            <span class="tari-name"><?= htmlspecialchars($tari['title']) ?></span>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>

        <p class="sec-footer">
            Tari tersebut bisa menjadi populer karena memiliki keunikan yang membuatnya berbeda dari seni pertunjukan
            lain.
            Gerakan dan irama setiap tarian khas daerah selalu berhasil memikat penonton, apalagi dipadukan dengan musik
            tradisional yang indah.
        </p>
    </section>

    <!-- SECTION 3 — TOKOH -->
    <section class="section-tokoh">

        <div class="tokoh-header">
            <span class="tokoh-header-title">Tokoh</span>
            <a href="halamantokoh.php" class="btn-lihat">Lihat Selengkapnya</a>
        </div>

        <hr class="tokoh-divider">

        <?php if ($tokoh_utama): ?>
            <div class="tokoh-main">
                <div class="tokoh-main-left">
                    <h2 class="tokoh-main-title"><?= htmlspecialchars($tokoh_utama['title']) ?></h2>
                    <p class="tokoh-main-desc">
                        <?= htmlspecialchars(mb_substr(strip_tags($tokoh_utama['content']), 0, 220)) ?>...
                    </p>
                </div>
                <a href="detail_artikel.php?id=<?= $tokoh_utama['id'] ?>" style="text-decoration:none;">
                    <div class="tokoh-main-img-wrap">
                        <div class="img-box">
                            <img src="dashboard/upload/<?= htmlspecialchars($tokoh_utama['image']) ?>"
                                alt="<?= htmlspecialchars($tokoh_utama['title']) ?>">
                        </div>
                        <div class="img-line"></div>
                    </div>
                </a>
            </div>
        <?php endif; ?>

        <div class="tokoh-grid">
            <?php foreach ($tokoh_grid as $tokoh): ?>
                <a href="detail_artikel.php?id=<?= $tokoh['id'] ?>" class="tokoh-card-link">
                    <div class="tokoh-card">
                        <div class="tokoh-card-img-wrap">
                            <div class="img-box">
                                <img src="dashboard/upload/<?= htmlspecialchars($tokoh['image']) ?>"
                                    alt="<?= htmlspecialchars($tokoh['title']) ?>"
                                    onerror="this.src='images/placeholder.png'">
                            </div>
                            <div class="img-line"></div>
                        </div>
                        <span class="tokoh-card-label">Tokoh</span>
                        <span class="tokoh-card-name"><?= htmlspecialchars($tokoh['title']) ?></span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>

        <div class="tokoh-quote">
            <p class="tokoh-quote-text">"Melalui tari, kita belajar menjaga warisan budaya bangsa."</p>
            <span class="tokoh-quote-author">— Didik Nini Thowok</span>
        </div>

    </section>

    <!-- SECTION 4 — PUSTAKA INDONESIA -->
    <section class="section-pustaka">

        <div class="pustaka-header">
            <span class="pustaka-header-title">Pustaka Indonesia</span>
            <a href="halamanpustakaindonesia.php" class="btn-lihat-pustaka">Lihat Selengkapnya</a>
        </div>

        <hr class="pustaka-divider">

        <?php if ($pustaka_utama): ?>
            <div class="pustaka-main">
                <div class="pustaka-main-left">
                    <span class="pustaka-label">Kesenian</span>
                    <h2 class="pustaka-main-title"><?= htmlspecialchars($pustaka_utama['title']) ?></h2>
                    <p class="pustaka-main-desc">
                        <?= htmlspecialchars(mb_substr(str_replace(['#', '—'], '', strip_tags($pustaka_utama['content'])), 0, 300)) ?>...
                    </p>
                </div>
                <a href="detail_artikel.php?id=<?= $pustaka_utama['id'] ?>" style="text-decoration:none;">
                    <div class="pustaka-main-img-wrap">
                        <div class="img-box">
                            <img src="upload/<?= htmlspecialchars($pustaka_utama['image']) ?>"
                                alt="<?= htmlspecialchars($pustaka_utama['title']) ?>"
                                onerror="this.src='images/taripustakaindonesia.png'">
                        </div>
                        <div class="img-line"></div>
                    </div>
                </a>
            </div>
        <?php endif; ?>

        <div class="pustaka-grid">
            <?php foreach ($pustaka_grid as $artikel): ?>
                <a href="detail_artikel.php?id=<?= $artikel['id'] ?>" style="text-decoration:none;">
                    <div class="pustaka-card">
                        <div class="pustaka-card-img-wrap">
                            <div class="img-box">
                                <img src="dashboard/upload/<?= htmlspecialchars($artikel['image']) ?>"
                                    alt="<?= htmlspecialchars($artikel['title']) ?>"
                                    onerror="this.src='images/placeholder.png'">
                            </div>
                            <div class="img-line"></div>
                        </div>
                        <span class="pustaka-card-label">Properti</span>
                        <span class="pustaka-card-name"><?= htmlspecialchars($artikel['title']) ?></span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>

    </section>

    <!-- SECTION — AGENDA BUDAYA -->
    <section class="section-agenda">

        <div class="agenda-header">
            <span class="agenda-header-title">Agenda budaya</span>
            <a href="halamanagendabudaya.php" class="btn-lihat-agenda">Lihat selengkapnya</a>
        </div>

        <hr class="agenda-divider">

        <!-- Festival -->
        <div class="agenda-festival">
            <div class="agenda-festival-left">
                <span class="agenda-festival-tag">Festival</span>
                <?php if ($festival): ?>
                    <h2 class="agenda-festival-title"><?= htmlspecialchars($festival['title']) ?></h2>
                <?php else: ?>
                    <h2 class="agenda-festival-title">Pesta Tari Tradisional Nusantara</h2>
                <?php endif; ?>
                <div class="agenda-info-list">
                    <div class="agenda-info-item">
                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#483834">
                            <g id="SVGRepo_iconCarrier">
                                <path
                                    d="M3 9H21M7 3V5M17 3V5M6 13H8M6 17H8M11 13H13M11 17H13M16 13H18M16 17H18M6.2 21H17.8C18.9201 21 19.4802 21 19.908 20.782C20.2843 20.5903 20.5903 20.2843 20.782 19.908C21 19.4802 21 18.9201 21 17.8V8.2C21 7.07989 21 6.51984 20.782 6.09202C20.5903 5.71569 20.2843 5.40973 19.908 5.21799C19.4802 5 18.9201 5 17.8 5H6.2C5.0799 5 4.51984 5 4.09202 5.21799C3.71569 5.40973 3.40973 5.71569 3.21799 6.09202C3 6.51984 3 7.07989 3 8.2V17.8C3 18.9201 3 19.4802 3.21799 19.908C3.40973 20.2843 3.71569 20.5903 4.09202 20.782C4.51984 21 5.07989 21 6.2 21Z"
                                    stroke="#483834" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                </path>
                            </g>
                        </svg>
                        <span class="agenda-info-text">15 – 18 Agustus 2024</span>
                    </div>
                    <div class="agenda-info-item">
                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#483834">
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
                            <span class="venue-name">Taman Budaya Surabaya</span>
                            <span class="venue-address">( Jl. Genteng Kali No. 85 )</span>
                        </span>
                    </div>
                    <div class="agenda-info-item">
                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#483834">
                            <g id="SVGRepo_iconCarrier">
                                <path
                                    d="M12 17V12L9.5 13.5M21 12C21 16.9706 16.9706 21 12 21C7.02944 21 3 16.9706 3 12C3 7.02944 7.02944 3 12 3C16.9706 3 21 7.02944 21 12Z"
                                    stroke="#483834" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                </path>
                            </g>
                        </svg>
                        <span class="agenda-info-text">18.00 – 22.00 WIB</span>
                    </div>
                    <div class="agenda-info-item">
                        <svg fill="#483834" version="1.1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"
                            stroke="#483834">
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
                        <span class="agenda-info-text">Gratis</span>
                    </div>
                </div>
            </div>

            <?php if ($festival): ?>
                <a href="detail_artikel.php?id=<?= $festival['id'] ?>" style="text-decoration:none;">
                <?php endif; ?>
                <div class="agenda-festival-img-wrap">
                    <div class="img-box">
                        <img src="images/pestatradisionalnusantara.png" alt="Pesta Tari Tradisional Nusantara">
                    </div>
                    <div class="img-line"></div>
                </div>
                <?php if ($festival): ?>
                </a>
            <?php endif; ?>
        </div>

        <!-- Kesenian -->
        <div class="agenda-kesenian">
            <?php if ($kesenian): ?>
                <a href="detail_artikel.php?id=<?= $kesenian['id'] ?>" class="agenda-kesenian-img-link">
                <?php else: ?>
                    <a href="populerjawatimur.php" class="agenda-kesenian-img-link">
                    <?php endif; ?>
                    <div class="agenda-kesenian-img-wrap">
                        <div class="img-box">
                            <img src="dashboard/upload/<?= htmlspecialchars($kesenian['image']) ?>" alt="Reog Ponorogo">
                        </div>
                        <div class="img-line"></div>
                    </div>
                </a>

                <div class="agenda-kesenian-right">
                    <span class="agenda-kesenian-tag">Kesenian</span>
                    <?php if ($kesenian): ?>
                        <h2 class="agenda-kesenian-title"><?= htmlspecialchars($kesenian['title']) ?></h2>
                    <?php else: ?>
                        <h2 class="agenda-kesenian-title">Reog Ponorogo: Antara Seni, Kekuatan, dan Tradisi</h2>
                    <?php endif; ?>
                    <p class="agenda-kesenian-desc">
                        <?= htmlspecialchars(mb_substr(str_replace(['#', '—'], '', strip_tags($kesenian['content'])), 0, 300)) ?>...
                    </p>
                </div>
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