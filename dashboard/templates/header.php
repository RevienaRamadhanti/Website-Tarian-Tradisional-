<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tarian Tradisional</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 240px;
            --sidebar-bg: #483834;
            --sidebar-hover: #2d3448;
            --accent: #4f8ef7;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #f0f2f7;
        }

        .sidebar {
            width: var(--sidebar-width);
            background: #2D1E17;
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            z-index: 100;
        }

        .sidebar-brand {
            padding: 20px 22px 16px;
            border-bottom: 1px solid #2d3448;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar-brand .logo-icon {
            width: 36px;
            height: 36px;
            background: var(--accent);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            color: white;
        }

        .sidebar-brand span {
            font-size: 18px;
            font-weight: 700;
            color: white;
        }

        .sidebar-section {
            padding: 18px 14px 6px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: #5a6478;
        }

        .sidebar nav a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 16px;
            margin: 2px 8px;
            border-radius: 8px;
            color: #FFFFFF;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.15s;
        }

        .sidebar nav a i {
            font-size: 16px;
            width: 20px;
            text-align: center;
        }

        .sidebar nav a:hover {
            background: #483834;
            color: white;
        }

        .sidebar nav a.active {
            background: #483834;
            color: white;
            font-weight: 600;
        }

        .sidebar-divider {
            border: none;
            border-top: 1px solid #2d3448;
            margin: 10px 16px;
        }

        .sidebar-user {
            margin-top: auto;
            padding: 14px 16px;
            border-top: 1px solid #2d3448;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar-user .avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: var(--accent);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: white;
            font-size: 14px;
            flex-shrink: 0;
        }

        .sidebar-user .info .name {
            font-size: 13px;
            font-weight: 600;
            color: #e2e8f0;
            line-height: 1.2;
        }

        .sidebar-user .info .level {
            font-size: 11px;
            color: #5a6478;
        }

        .sidebar-user a.logout-btn {
            margin-left: auto;
            color: #5a6478;
            font-size: 16px;
            text-decoration: none;
            transition: color 0.15s;
        }

        .sidebar-user a.logout-btn:hover {
            color: #ef4444;
        }

        .main {
            margin-left: var(--sidebar-width);
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .topbar {
            padding: 21px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .topbar .page-title {
            font-size: 30px;
            font-weight: 800;
            color: #483834;
            margin-left: 25px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .content {
            flex: 1;
            padding: 28px;
        }

        .footer {
            background: #eee;
            padding: 10px;
            text-align: center;
            font-size: 12px;
            color: #9aa5b8;
        }

        .stat-card-special {
            background: #2D1E17 !important;
        }

        .stat-card-special div.stat-val {
            color: white !important;
        }

        .stat-card {
            width: 100%;
            height: 99px;
            background: white;
            border-radius: 14px;
            padding: 22px;
            border: 1px solid #e5e9f0;
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .stat-card .stat-val {
            font-size: 26px;
            font-weight: 800;
            color: #483834;
            line-height: 1;
        }

        .stat-card .stat-lbl {
            font-size: 12px;
            color: #9aa5b8;
            margin-top: 3px;
        }

        .content-card {
            background: white;
            border-radius: 14px;
            border: 1px solid #e5e9f0;
            overflow: hidden;
        }

        .content-card .card-header-custom {
            padding: 16px 20px;
            border-bottom: 1px solid #e5e9f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .content-card .card-header-custom h6 {
            margin: 0;
            font-weight: 700;
            font-size: 20px;
            color: #483834;
        }

        table thead th {
            background: #f8fafc;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
            border-bottom: 2px solid #e5e9f0 !important;
        }

        table tbody tr:hover {
            background: #fafbff;
        }

        .btn-action {
            font-size: 12px;
            padding: 4px 10px;
            border-radius: 6px;
        }
    </style>
</head>

<body>

    <?php
    include_once __DIR__ . "/../koneksi.php";

    $page_labels = [
        'dashboard' => 'Dashboard',
        'user' => 'User',
        'berita' => 'Berita',
        'laporan_user' => 'Laporan User',
        'detail_user' => 'Detail User',
        'detail_berita' => 'Detail Berita',
        'detail_laporan' => 'Detail Laporan',
        'form_tambah_berita' => 'Tambah Berita',
        'form_edit_berita' => 'Edit Berita',
        'form_tambah_user' => 'Tambah User',
        'form_edit_user' => 'Edit User',
        'settings' => 'Pengaturan Akun',
    ];

    $topbar_title = $page_labels[$page] ?? 'Dashboard';

    // Hitung notif laporan masuk (hanya admin)
    $notif_count = 0;
    if ($_SESSION['level'] == 'admin') {
        $notif_result = $koneksi->query("SELECT COUNT(*) as total FROM tb_laporan WHERE status = 'masuk'");
        if ($notif_result) {
            $notif_count = $notif_result->fetch_assoc()['total'];
        }
    }
    ?>

    <!-- TOPBAR -->
    <div style="margin-left: var(--sidebar-width); z-index: 50;">
        <div class="topbar">

            <!-- Judul Halaman -->
            <div class="page-title"><?= $topbar_title ?></div>

            <!-- Kanan: Lonceng + Profile -->
            <div class="topbar-right">

                <!-- Tombol Lonceng -->
                <a href="?page=laporan_user" id="bell-wrap"
                    style="position: relative; cursor: pointer; text-decoration: none;">
                    <div style="width: 40px; height: 40px; border-radius: 50%; background: #483834;
                                display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-bell" style="color: white; font-size: 18px;"></i>
                    </div>
                    <?php if ($notif_count > 0): ?>
                        <span id="notif-badge" style="position: absolute; top: -4px; right: -4px;
                                     background: #ef4444; color: white;
                                     font-size: 10px; font-weight: 700;
                                     width: 18px; height: 18px; border-radius: 50%;
                                     display: flex; align-items: center; justify-content: center;
                                     border: 2px solid #f0f2f7;">
                            <?= $notif_count > 9 ? '9+' : $notif_count ?>
                        </span>
                    <?php endif; ?>
                </a>

                <!-- Profile -->
                <div style="display: flex; align-items: center; gap: 8px;">
                    <div style="width: 40px; height: 40px; border-radius: 50%; background: #483834;
                                display: flex; align-items: center; justify-content: center;
                                font-weight: 700; font-size: 14px; color: white;">
                    </div>
                    <div>
                        <div style="font-size: 13px; font-weight: 600; color: #483834; line-height: 1.2;">
                            <?= htmlspecialchars($_SESSION['username'] ?? 'Admin') ?>
                        </div>
                        <div style="font-size: 11px; color: #483834; line-height: 1.2;">
                            <?= htmlspecialchars(ucfirst($_SESSION['level'] ?? 'Admin')) ?>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
        function refreshNotifBadge() {
            fetch('?page=get_notif_count')
                .then(r => r.json())
                .then(data => {
                    const badge = document.getElementById('notif-badge');
                    const bell = document.getElementById('bell-wrap');
                    if (data.count > 0) {
                        const label = data.count > 9 ? '9+' : data.count;
                        if (!badge) {
                            const span = document.createElement('span');
                            span.id = 'notif-badge';
                            span.innerText = label;
                            span.style.cssText = `position:absolute;top:-4px;right:-4px;
                                background:#ef4444;color:white;font-size:10px;font-weight:700;
                                width:18px;height:18px;border-radius:50%;
                                display:flex;align-items:center;justify-content:center;
                                border:2px solid #f0f2f7;`;
                            bell.appendChild(span);
                        } else {
                            badge.innerText = label;
                        }
                    } else {
                        if (badge) badge.remove();
                    }
                })
                .catch(() => { });
        }

        refreshNotifBadge(); 
        setInterval(refreshNotifBadge, 3000); 
    </script>

    <main>