<?php
include '../koneksi.php';
session_start();

if (!isset($_SESSION['username']) || $_SESSION['level'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'] ?? 0;
$stmt = $koneksi->prepare("SELECT * FROM tb_laporan WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$laporan = $result->fetch_assoc();

if (!$laporan) {
    header("Location: laporan.php");
    exit;
}

// Notif setelah update status
$notif = $_GET['notif'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Laporan - GriselNews</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f1f5f9;
            display: flex;
            min-height: 100vh;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 260px;
            background: #2D1E17;
            color: white;
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            z-index: 100;
        }

        .sidebar-brand {
            padding: 24px 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .sidebar-brand span {
            font-size: 1.2rem;
            font-weight: 700;
            color: #fff;
        }

        .sidebar-brand .heart {
            color: #e74c3c;
        }

        .sidebar-menu {
            padding: 20px 12px;
            flex: 1;
        }

        .menu-label {
            font-size: 0.7rem;
            letter-spacing: 1.5px;
            color: rgba(255, 255, 255, 0.35);
            padding: 0 8px;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            border-radius: 8px;
            color: rgba(255, 255, 255, 0.65);
            text-decoration: none;
            font-size: 0.9rem;
            margin-bottom: 4px;
            transition: all 0.2s;
        }

        .menu-item:hover {
            background: rgba(255, 255, 255, 0.08);
            color: #fff;
        }

        .menu-item.active {
            background: #483834;
            color: #fff;
        }

        .sidebar-footer {
            padding: 16px 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .sidebar-footer .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .avatar {
            width: 36px;
            height: 36px;
            background: #3b82f6;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.9rem;
            color: white;
        }

        .sidebar-footer .name {
            font-size: 0.85rem;
            font-weight: 600;
            color: #fff;
        }

        .sidebar-footer .role {
            font-size: 0.72rem;
            color: rgba(255, 255, 255, 0.45);
        }

        .logout-btn {
            color: rgba(255, 255, 255, 0.45);
            text-decoration: none;
            font-size: 1rem;
            transition: color 0.2s;
        }

        .logout-btn:hover {
            color: #e74c3c;
        }

        /* ===== MAIN ===== */
        .main {
            margin-left: 260px;
            flex: 1;
            padding: 30px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #64748b;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 20px;
            transition: color 0.2s;
        }

        .back-link:hover {
            color: #3b82f6;
        }

        .page-title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.3rem;
            font-weight: 700;
            color: #483834;
            margin-bottom: 24px;
        }

        .page-title i {
            color: #3b82f6;
        }

        /* NOTIFIKASI */
        .notif {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .notif.sukses {
            background: #d1fae5;
            color: #065f46;
            border-left: 4px solid #10b981;
        }

        .notif.info {
            background: #dbeafe;
            color: #1e40af;
            border-left: 4px solid #3b82f6;
        }

        /* LAYOUT GRID */
        .detail-grid {
            display: grid;
            grid-template-columns: 1fr 300px;
            gap: 20px;
            align-items: start;
        }

        .card {
            background: white;
            border-radius: 14px;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.06);
            padding: 24px;
        }

        .card-title {
            font-size: 0.75rem;
            font-weight: 700;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 18px;
            padding-bottom: 14px;
            border-bottom: 1px solid #f1f5f9;
        }

        /* INFO ROWS */
        .info-row {
            display: flex;
            gap: 12px;
            margin-bottom: 16px;
            align-items: flex-start;
        }

        .info-icon {
            width: 36px;
            height: 36px;
            background: #f1f5f9;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
            font-size: 0.85rem;
            flex-shrink: 0;
            margin-top: 2px;
        }

        .info-label {
            font-size: 0.75rem;
            color: #94a3b8;
            margin-bottom: 3px;
        }

        .info-value {
            font-size: 0.9rem;
            color: #1e2433;
            font-weight: 500;
        }

        /* PESAN BOX */
        .pesan-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 18px;
            font-size: 0.9rem;
            color: #374151;
            line-height: 1.7;
            margin-top: 6px;
            white-space: pre-wrap;
        }

        /* STATUS CARD (kanan) */
        .status-section {
            margin-bottom: 20px;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.82rem;
            font-weight: 700;
        }

        .status-badge.masuk {
            background: #fef3c7;
            color: #d97706;
        }

        .status-badge.proses {
            background: #dbeafe;
            color: #2563eb;
        }

        .status-badge.selesai {
            background: #d1fae5;
            color: #059669;
        }

        .status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
        }

        .masuk .status-dot {
            background: #d97706;
        }

        .proses .status-dot {
            background: #2563eb;
        }

        .selesai .status-dot {
            background: #059669;
        }

        /* ACTION BUTTONS */
        .action-buttons {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .btn-action {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 20px;
            border: none;
            border-radius: 10px;
            font-size: 0.875rem;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s;
            width: 100%;
        }

        .btn-proses {
            background: #3b82f6;
            color: white;
        }

        .btn-proses:hover {
            background: #2563eb;
            transform: translateY(-1px);
        }

        .btn-selesai {
            background: #10b981;
            color: white;
        }

        .btn-selesai:hover {
            background: #059669;
            transform: translateY(-1px);
        }

        .btn-disabled {
            background: #f1f5f9;
            color: #94a3b8;
            cursor: not-allowed;
        }

        .divider {
            height: 1px;
            background: #f1f5f9;
            margin: 16px 0;
        }

        .meta-info {
            font-size: 0.78rem;
            color: #94a3b8;
            line-height: 1.8;
        }

        .meta-info strong {
            color: #64748b;
        }

        /* Timeline status */
        .timeline {
            margin-top: 6px;
        }

        .timeline-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 0;
            font-size: 0.82rem;
        }

        .timeline-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .tl-done .timeline-dot {
            background: #10b981;
        }

        .tl-active .timeline-dot {
            background: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
        }

        .tl-pending .timeline-dot {
            background: #e2e8f0;
        }

        .tl-done .tl-label {
            color: #374151;
            font-weight: 500;
        }

        .tl-active .tl-label {
            color: #1d4ed8;
            font-weight: 700;
        }

        .tl-pending .tl-label {
            color: #94a3b8;
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <span class="heart">♥</span>
            <span>GriselNews</span>
        </div>

        <nav class="sidebar-menu">
            <div class="menu-label">Menu</div>
            <a href="index.php?page=dashboard" class="menu-item">
                <i class="fa-solid fa-gauge"></i> Dashboard
            </a>
            <a href="index.php?page=user" class="menu-item">
                <i class="fa-solid fa-users"></i> User
            </a>
            <a href="index.php?page=berita" class="menu-item">
                <i class="fa-solid fa-newspaper"></i> Berita
            </a>
            <a href="laporan.php" class="menu-item active">
                <i class="fa-solid fa-flag"></i> Laporan
            </a>
        </nav>

        <div class="sidebar-footer">
            <div class="user-info">
                <div class="avatar"><?= strtoupper(substr($_SESSION['username'], 0, 1)) ?></div>
                <div>
                    <div class="name"><?= htmlspecialchars($_SESSION['username']) ?></div>
                    <div class="role">Admin</div>
                </div>
            </div>
            <a href="../logout.php" class="logout-btn" title="Logout">
                <i class="fa-solid fa-arrow-right-from-bracket"></i>
            </a>
        </div>
    </aside>

    <!-- MAIN -->
    <main class="main">

        <a href="laporan.php" class="back-link">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Laporan
        </a>

        <div class="page-title">
            <i class="fa-solid fa-file-lines"></i>
            Detail Laporan #<?= $laporan['id'] ?>
        </div>

        <?php if ($notif === 'proses'): ?>
            <div class="notif info">
                <i class="fa-solid fa-spinner fa-spin"></i>
                Status laporan berhasil diubah menjadi <strong>Diproses</strong>.
            </div>
        <?php elseif ($notif === 'selesai'): ?>
            <div class="notif sukses">
                <i class="fa-solid fa-circle-check"></i>
                Laporan telah ditandai <strong>Selesai</strong>. Terima kasih!
            </div>
        <?php endif; ?>

        <div class="detail-grid">

            <!-- KIRI: Detail Laporan -->
            <div>
                <div class="card">
                    <div class="card-title"><i class="fa-solid fa-user"></i> &nbsp;Informasi Pengirim</div>

                    <div class="info-row">
                        <div class="info-icon"><i class="fa-solid fa-user"></i></div>
                        <div>
                            <div class="info-label">Nama Lengkap</div>
                            <div class="info-value"><?= htmlspecialchars($laporan['nama']) ?></div>
                        </div>
                    </div>

                    <div class="info-row">
                        <div class="info-icon"><i class="fa-solid fa-envelope"></i></div>
                        <div>
                            <div class="info-label">Email</div>
                            <div class="info-value"><?= htmlspecialchars($laporan['email']) ?></div>
                        </div>
                    </div>

                    <?php if (!empty($laporan['telp'])): ?>
                        <div class="info-row">
                            <div class="info-icon"><i class="fa-solid fa-phone"></i></div>
                            <div>
                                <div class="info-label">Nomor Telepon</div>
                                <div class="info-value"><?= htmlspecialchars($laporan['telp']) ?></div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="info-row">
                        <div class="info-icon"><i class="fa-solid fa-tag"></i></div>
                        <div>
                            <div class="info-label">Topik / Tentang</div>
                            <div class="info-value"><?= htmlspecialchars($laporan['tentang']) ?></div>
                        </div>
                    </div>

                    <div class="divider"></div>

                    <div class="card-title"><i class="fa-solid fa-message"></i> &nbsp;Pesan</div>
                    <div class="pesan-box"><?= htmlspecialchars($laporan['pesan']) ?></div>
                </div>
            </div>

            <!-- KANAN: Status & Aksi -->
            <div>
                <div class="card">
                    <div class="card-title"><i class="fa-solid fa-circle-dot"></i> &nbsp;Status Laporan</div>

                    <div class="status-section">
                        <span class="status-badge <?= $laporan['status'] ?>">
                            <span class="status-dot"></span>
                            <?php
                            $label = ['masuk' => 'Masuk', 'proses' => 'Diproses', 'selesai' => 'Selesai'];
                            echo $label[$laporan['status']] ?? ucfirst($laporan['status']);
                            ?>
                        </span>
                    </div>

                    <!-- Timeline -->
                    <div class="timeline">
                        <?php
                        $statuses = ['masuk', 'proses', 'selesai'];
                        $current_idx = array_search($laporan['status'], $statuses);
                        $labels = ['Laporan Masuk', 'Sedang Diproses', 'Selesai'];
                        foreach ($statuses as $i => $s):
                            if ($i < $current_idx)
                                $cls = 'tl-done';
                            elseif ($i === $current_idx)
                                $cls = 'tl-active';
                            else
                                $cls = 'tl-pending';
                            ?>
                            <div class="timeline-item <?= $cls ?>">
                                <div class="timeline-dot"></div>
                                <span class="tl-label"><?= $labels[$i] ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="divider"></div>

                    <div class="card-title"><i class="fa-solid fa-bolt"></i> &nbsp;Aksi</div>

                    <div class="action-buttons">
                        <?php if ($laporan['status'] === 'masuk'): ?>
                            <a href="update_status_laporan.php?id=<?= $laporan['id'] ?>&status=proses"
                                class="btn-action btn-proses">
                                <i class="fa-solid fa-spinner"></i> Tandai Diproses
                            </a>
                            <a href="update_status_laporan.php?id=<?= $laporan['id'] ?>&status=selesai"
                                class="btn-action btn-selesai">
                                <i class="fa-solid fa-circle-check"></i> Tandai Selesai
                            </a>

                        <?php elseif ($laporan['status'] === 'proses'): ?>
                            <button class="btn-action btn-disabled" disabled>
                                <i class="fa-solid fa-spinner fa-spin"></i> Sedang Diproses
                            </button>
                            <a href="update_status_laporan.php?id=<?= $laporan['id'] ?>&status=selesai"
                                class="btn-action btn-selesai">
                                <i class="fa-solid fa-circle-check"></i> Tandai Selesai
                            </a>

                        <?php else: ?>
                            <button class="btn-action btn-disabled" disabled>
                                <i class="fa-solid fa-circle-check"></i> Laporan Selesai
                            </button>
                        <?php endif; ?>
                    </div>

                    <div class="divider"></div>

                    <div class="meta-info">
                        <strong>ID Laporan:</strong> #<?= $laporan['id'] ?><br>
                        <strong>Dikirim:</strong> <?= date('d M Y, H:i', strtotime($laporan['created_at'])) ?> WIB
                    </div>
                </div>
            </div>

        </div>
    </main>

</body>

</html>