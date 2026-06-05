<?php
include_once __DIR__ . "/../koneksi.php";

if (!isset($_GET['id'])) {
    header("Location: ?page=berita");
    exit;
}

$id = (int) $_GET['id'];
$row = $koneksi->query("SELECT * FROM artikel WHERE id=$id")->fetch_assoc();

if (!$row) {
    echo '<div class="alert alert-danger">Berita tidak ditemukan.</div>';
    return;
}
?>

<div class="mb-3">
    <a href="?page=berita" class="btn btn-sm btn-outline-secondary btn-action">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>

<div class="content-card">
    <div class="card-header-custom">
        <h6><i class="bi bi-newspaper me-2 text-primary"></i>Detail Berita</h6>
        <?php if ($_SESSION['level'] == 'admin'): ?>
            <a href="?page=form_edit_berita&id=<?= $row['id'] ?>" class="btn btn-warning btn-sm btn-action">
                <i class="bi bi-pencil me-1"></i>Edit
            </a>
        <?php endif; ?>
    </div>
    <div style="padding:24px;">
        <?php if (!empty($row['image'])): ?>
            <img src="upload/<?= htmlspecialchars($row['image']) ?>"
                style="width:100%; max-height:320px; object-fit:cover; border-radius:10px; margin-bottom:20px;">
        <?php endif; ?>
        <h4 style="font-weight:800; color:#1a1f2e;"><?= htmlspecialchars($row['title']) ?></h4>
        <div class="d-flex gap-3 mb-3" style="font-size:13px; color:#9aa5b8;">
            <span><i class="bi bi-person me-1"></i><?= htmlspecialchars($row['author']) ?></span>
            <span><i class="bi bi-calendar me-1"></i><?= $row['date'] ?></span>
        </div>
        <hr style="border-color:#e5e9f0;">
        <div style="line-height:1.8; color:#374151; font-size:15px;">
            <?= nl2br(htmlspecialchars($row['content'])) ?>
        </div>
    </div>
</div>