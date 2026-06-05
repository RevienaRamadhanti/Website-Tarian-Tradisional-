<?php
if ($_SESSION['level'] != 'admin') {
    header("Location: ?page=dashboard"); exit;
}

include_once __DIR__ . "/../koneksi.php";

if (!isset($_GET['id'])) { header("Location: ?page=user"); exit; }
$id  = (int)$_GET['id'];
$row = $koneksi->query("SELECT * FROM tb_user2 WHERE id=$id")->fetch_assoc();
if (!$row) { header("Location: ?page=user"); exit; }

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($koneksi->real_escape_string($_POST['username']));
    $level    = in_array($_POST['level'], ['admin','user']) ? $_POST['level'] : 'user';
    $password = trim($_POST['password']);

    // Cek duplikat username (selain diri sendiri)
    $cek = $koneksi->query("SELECT id FROM tb_user2 WHERE username='$username' AND id != $id");
    if ($cek->num_rows > 0) {
        $error = 'Username sudah digunakan oleh user lain!';
    } elseif (!empty($password) && strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } else {
        if (!empty($password)) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $sql  = "UPDATE tb_user2 SET username='$username', password='$hash', level='$level' WHERE id=$id";
        } else {
            $sql  = "UPDATE tb_user2 SET username='$username', level='$level' WHERE id=$id";
        }

        if ($koneksi->query($sql)) {
            header("Location: ?page=user&msg=edit"); exit;
        } else {
            $error = 'Gagal memperbarui: ' . $koneksi->error;
        }
    }
}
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
                <h6><i class="bi bi-person-gear me-2 text-warning"></i>Edit User</h6>
            </div>
            <div style="padding:24px;">
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>

                <form action="?page=form_edit_user&id=<?= $id ?>" method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Username <span class="text-danger">*</span></label>
                        <input type="text" name="username" class="form-control" required
                               value="<?= htmlspecialchars($row['username']) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password Baru</label>
                        <input type="password" name="password" class="form-control"
                               placeholder="Kosongkan jika tidak ingin ganti password">
                        <small class="text-muted">Min. 6 karakter jika ingin mengganti.</small>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Level <span class="text-danger">*</span></label>
                        <select name="level" class="form-select">
                            <option value="user"  <?= $row['level'] == 'user'  ? 'selected' : '' ?>>User</option>
                            <option value="admin" <?= $row['level'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                        </select>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-save me-1"></i>Update
                        </button>
                        <a href="?page=user" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>