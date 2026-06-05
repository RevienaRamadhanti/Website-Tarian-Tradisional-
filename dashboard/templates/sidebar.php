<?php
// templates/sidebar.php
if (!isset($koneksi))
    include_once __DIR__ . "/../koneksi.php";
?>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Montserrat+Alternates:wght@600;700&family=Poppins:wght@400;500;600&display=swap');

    /* ── SIDEBAR ── */
    .sidebar {
        width: 260px;
        min-height: 100vh;
        background: #2D1E17;
        display: flex;
        flex-direction: column;
        font-family: 'Poppins', sans-serif;
        flex-shrink: 0;
        position: fixed;
        top: 0;
        left: 0;
        bottom: 0;
        z-index: 100;
    }

    /* BRAND */
    .sidebar-brand {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 22px 20px 18px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.07);
    }

    .logo-sidebar {
        width: 48px;
        height: 48px;
        border-radius: 8px;
        object-fit: contain;
        flex-shrink: 0;
    }

    .logo-fallback {
        width: 48px;
        height: 48px;
        border-radius: 8px;
        background: #483834;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #C5C3C2;
        font-size: 22px;
        flex-shrink: 0;
    }

    .sidebar-brand span {
        font-family: 'Montserrat Alternates', sans-serif;
        font-weight: 700;
        font-size: 15px;
        color: #FBF5DD;
        line-height: 1.25;
    }

    /* SECTION LABEL */
    .sidebar-section {
        font-family: 'Poppins', sans-serif;
        font-size: 10px;
        font-weight: 600;
        letter-spacing: 1.8px;
        text-transform: uppercase;
        color: #FBF5DD;
        padding: 20px 22px 8px;
    }

    /* NAV */
    nav {
        display: flex;
        flex-direction: column;
        gap: 2px;
        padding: 0 12px;
        flex: 1;
    }

    nav a {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 11px 14px;
        border-radius: 10px;
        color: rgba(255, 255, 255, 0.50);
        text-decoration: none;
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
        font-weight: 400;
        transition: background 0.15s, color 0.15s;
    }

    nav a i {
        font-size: 19px;
        flex-shrink: 0;
        color: rgba(255, 255, 255, 0.40);
        transition: color 0.15s;
        width: 22px;
        text-align: center;
    }

    nav a:hover {
        background: rgba(255, 255, 255, 0.06);
        color: rgba(255, 255, 255, 0.85);
    }

    nav a:hover i {
        color: rgba(255, 255, 255, 0.75);
    }

    nav a.active {
        background: #7A6258;
        color: #FFFFFF;
        font-weight: 500;
    }

    nav a.active i {
        color: #FFFFFF;
    }

    /* DIVIDER */
    .sidebar-divider {
        width: calc(100% - 44px);
        height: 1px;
        background: rgba(255, 255, 255, 0.10);
        border: none;
        margin: 16px 22px;
    }

    .info {
        flex: 1;
        min-width: 0;
    }


    .logout-btn {
        color: #FBF5DD;
        font-size: 19px;
        text-decoration: none;
        transition: color 0.15s;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        padding-left: 200px;
    }

    .logout-btn:hover {
        color: #FFFFFF;
    }
</style>

<div class="sidebar">

    <!-- Brand -->
    <div class="sidebar-brand">
        <img src="../images/logoweb.png" alt="Logo" class="logo-sidebar"
            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
        <div class="logo-fallback" style="display:none;">
            <i class="bi bi-music-note-beamed"></i>
        </div>
        <span>Tarian Tradisional</span>
    </div>

    <!-- Menu label -->
    <div class="sidebar-section">Menu</div>

    <!-- Nav -->
    <nav>
        <a href="?page=dashboard" class="<?= $page == 'dashboard' ? 'active' : '' ?>">
            <i class="bi bi-grid-1x2"></i> Dashboard
        </a>

        <a href="?page=berita"
            class="<?= in_array($page, ['berita', 'detail_berita', 'form_tambah_berita', 'form_edit_berita']) ? 'active' : '' ?>">
            <i class="bi bi-journal-bookmark"></i> Artikel
        </a>

        <?php if ($_SESSION['level'] == 'admin'): ?>
            <a href="?page=laporan_user" class="<?= $page == 'laporan_user' ? 'active' : '' ?>">
                <i class="bi bi-envelope"></i> Laporan User
            </a>
            <a href="?page=settings" class="<?= $page == 'settings' ? 'active' : '' ?>">
                <i class="bi bi-gear"></i> Settings
            </a>
        <?php endif; ?>
    </nav>

    <hr class="sidebar-divider">
        <a href="logout.php" class="logout-btn" title="Logout">
            <i class="bi bi-box-arrow-right"></i>
        </a>
    </div>

</div>