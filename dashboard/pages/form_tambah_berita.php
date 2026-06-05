<?php

if ($_SESSION['level'] != 'admin') {
    header("Location: ?page=artikel");
    ob_end_flush();
    exit;
}

include_once __DIR__ . "/../koneksi.php";

$error = '';
$kategori_list = ['Tradisi', 'Tokoh', 'Properti', 'Festival', 'Kesenian'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title    = trim($koneksi->real_escape_string($_POST['title']));
    $content  = trim($koneksi->real_escape_string($_POST['content']));
    $author   = trim($koneksi->real_escape_string($_POST['author']));
    $kategori = trim($koneksi->real_escape_string($_POST['kategori']));
    $date     = date('Y-m-d');

    $image = '';
    if (!empty($_FILES['image']['name'])) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $file_type = mime_content_type($_FILES['image']['tmp_name']);
        $file_size = $_FILES['image']['size'];

        if (!in_array($file_type, $allowed_types)) {
            $error = 'Format gambar tidak valid. Gunakan JPG/PNG/GIF/WebP.';
        } elseif ($file_size > 2 * 1024 * 1024) {
            $error = 'Ukuran gambar maksimal 2MB.';
        } else {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $image = 'news_' . time() . '.' . $ext;
            $target = __DIR__ . "/../upload/" . $image;
            if (!move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                $error = 'Gagal mengupload gambar.';
            }
        }
    }

    if (!$error) {
        $sql = "INSERT INTO artikel (title, content, author, image, date, kategori)
                VALUES ('$title', '$content', '$author', '$image', '$date', '$kategori')";
        if ($koneksi->query($sql)) {
            while (ob_get_level() > 0) ob_end_clean();
            header("Location: ?page=berita&msg=tambah");
            exit;
        } else {
            $error = 'Gagal menyimpan data: ' . $koneksi->error;
        }
    }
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
                <h6><i class="bi bi-plus-circle me-2 text-primary"></i>Tambah Berita</h6>
            </div>
            <div style="padding:24px;">
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>

                <form action="?page=form_tambah_berita" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Judul <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" required
                            value="<?= htmlspecialchars($_POST['title'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Konten <span class="text-danger">*</span></label>
                        <textarea name="content" class="form-control" rows="6"
                            required><?= htmlspecialchars($_POST['content'] ?? '') ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Author <span class="text-danger">*</span></label>
                        <input type="text" name="author" class="form-control" required
                            value="<?= htmlspecialchars($_POST['author'] ?? $_SESSION['username']) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                        <select name="kategori" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($kategori_list as $kat): ?>
                                <option value="<?= $kat ?>"
                                    <?= ($_POST['kategori'] ?? '') === $kat ? 'selected' : '' ?>>
                                    <?= $kat ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Gambar (JPG/PNG/GIF, maks 2MB)</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i>Simpan
                        </button>
                        <a href="?page=berita" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php ob_end_flush(); ?>