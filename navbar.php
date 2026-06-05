<?php

?>

<style>
    body {
        padding-top: 80px;
    }

    .navbar {
        width: 1280px;
        height: 80px;
        background-color: #2D1E17;
        display: flex;
        align-items: center;
        padding: 0 40px;
        position: fixed;
        top: 0;
        left: 50%;
        transform: translateX(-50%);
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
        margin-left: 60px;
        flex: 1;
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

    .navbar-search {
        display: flex;
        align-items: center;
        gap: 8px;
        background: #FFFFFF;
        border-radius: 20px;
        width: 177px;
        height: 28px;
        padding: 0 10px;
        flex-shrink: 0;
    }

    .navbar-search img {
        width: 14px;
        height: 14px;
        object-fit: contain;
        flex-shrink: 0;
    }

    .navbar-search input {
        border: none;
        outline: none;
        background: transparent;
        font-family: 'Poppins', sans-serif;
        font-weight: 400;
        font-size: 12px;
        color: #333;
        width: 100%;
    }

    .navbar-search input::placeholder {
        color: #C4C4C4;
    }
</style>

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
    <div class="navbar-search">
        <img src="images/search.png" alt="Cari">
        <input type="text" placeholder="Cari...">
    </div>
</nav>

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