<?php
if ($_SESSION['level'] != 'admin') {
    header("Location: ?page=berita"); exit;
}

include_once __DIR__ . "/../koneksi.php";

if (!isset($_GET['id'])) { header("Location: ?page=berita"); exit; }
$id  = (int)$_GET['id'];
$row = $koneksi->query("SELECT * FROM artikel WHERE id=$id")->fetch_assoc();
if (!$row) { header("Location: ?page=berita"); exit; }

$error = '';
$kategori_list = ['Tradisi', 'Tokoh', 'Properti', 'Festival', 'Kesenian'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title    = trim($koneksi->real_escape_string($_POST['title']));
    $content  = trim($koneksi->real_escape_string($_POST['content']));
    $author   = trim($koneksi->real_escape_string($_POST['author']));
    $kategori = trim($koneksi->real_escape_string($_POST['kategori']));
    $image    = $row['image'];

    if (!empty($_FILES['image']['name'])) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $file_type     = mime_content_type($_FILES['image']['tmp_name']);
        $file_size     = $_FILES['image']['size'];

        if (!in_array($file_type, $allowed_types)) {
            $error = 'Format gambar tidak valid.';
        } elseif ($file_size > 2 * 1024 * 1024) {
            $error = 'Ukuran gambar maksimal 2MB.';
        } else {
            if (!empty($row['image'])) {
                $old = __DIR__ . "/../upload/" . $row['image'];
                if (file_exists($old)) unlink($old);
            }
            $ext    = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $image  = 'news_' . time() . '.' . $ext;
            $target = __DIR__ . "/../upload/" . $image;
            if (!move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                $error = 'Gagal mengupload gambar.';
            }
        }
    }

    if (!$error) {
        $sql = "UPDATE artikel SET title='$title', content='$content', author='$author', image='$image', kategori='$kategori' WHERE id=$id";
        if ($koneksi->query($sql)) {
            header("Location: ?page=berita&msg=edit"); exit;
        } else {
            $error = 'Gagal memperbarui data: ' . $koneksi->error;
        }
    }

    $row = array_merge($row, $_POST);
}
?>

<div class="mb-3">
    <a href="?page=berita" class="btn btn-sm btn-outline-secondary btn-action">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="content-card">
            <div class="card-header-custom">
                <h6><i class="bi bi-pencil-square me-2 text-warning"></i>Edit Berita</h6>
            </div>
            <div style="padding:24px;">
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>

                <form action="?page=form_edit_berita&id=<?= $id ?>" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Judul <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" required
                               value="<?= htmlspecialchars($row['title']) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Konten <span class="text-danger">*</span></label>
                        <textarea name="content" class="form-control" rows="6" required><?= htmlspecialchars($row['content']) ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Author <span class="text-danger">*</span></label>
                        <input type="text" name="author" class="form-control" required
                               value="<?= htmlspecialchars($row['author']) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                        <select name="kategori" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($kategori_list as $kat): ?>
                                <option value="<?= $kat ?>"
                                    <?= ($row['kategori'] ?? '') === $kat ? 'selected' : '' ?>>
                                    <?= $kat ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Gambar</label>
                        <?php if (!empty($row['image'])): ?>
                            <div class="mb-2">
                                <img src="upload/<?= htmlspecialchars($row['image']) ?>"
                                     height="80" style="border-radius:6px; object-fit:cover;">
                                <small class="text-muted d-block mt-1">Gambar saat ini. Upload baru untuk mengganti.</small>
                            </div>
                        <?php endif; ?>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-save me-1"></i>Update
                        </button>
                        <a href="?page=berita" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>