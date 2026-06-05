<?php
if ($_SESSION['level'] != 'admin') {
    header("Location: ?page=dashboard"); exit;
}

include_once __DIR__ . "/../koneksi.php";

if (!isset($_GET['id'])) { header("Location: ?page=user"); exit; }
$id  = (int)$_GET['id'];
$row = $koneksi->query("SELECT * FROM tb_user2 WHERE id=$id")->fetch_assoc();
if (!$row) { echo '<div class="alert alert-danger">User tidak ditemukan.</div>'; return; }
?>

<div class="mb-3">
    <a href="?page=user" class="btn btn-sm btn-outline-secondary btn-action">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="content-card">
            <div class="card-header-custom">
                <h6><i class="bi bi-person-circle me-2 text-primary"></i>Detail User</h6>
                <a href="?page=form_edit_user&id=<?= $row['id'] ?>" class="btn btn-warning btn-sm btn-action">
                    <i class="bi bi-pencil me-1"></i>Edit
                </a>
            </div>
            <div style="padding:28px; text-align:center;">
                <div style="width:72px;height:72px;border-radius:50%;background:#4f8ef7;
                            display:flex;align-items:center;justify-content:center;
                            color:white;font-weight:800;font-size:28px;margin:0 auto 16px;">
                    <?= strtoupper(substr($row['username'], 0, 1)) ?>
                </div>
                <h5 style="font-weight:800; color:#1a1f2e;"><?= htmlspecialchars($row['username']) ?></h5>
                <span class="badge bg-<?= $row['level'] == 'admin' ? 'warning text-dark' : 'secondary' ?> mb-3">
                    <?= ucfirst($row['level']) ?>
                </span>
                <hr style="border-color:#e5e9f0;">
                <div class="text-start">
                    <div class="mb-2">
                        <small class="text-muted d-block">ID</small>
                        <span style="font-weight:600;"><?= $row['id'] ?></span>
                    </div>
                    <div class="mb-2">
                        <small class="text-muted d-block">Username</small>
                        <span style="font-weight:600;"><?= htmlspecialchars($row['username']) ?></span>
                    </div>
                    <div>
                        <small class="text-muted d-block">Level Akses</small>
                        <span style="font-weight:600;"><?= ucfirst($row['level']) ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>