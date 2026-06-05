<?php
if ($_SESSION['level'] != 'admin') {
    header("Location: ?page=dashboard");
    exit;
}

include_once __DIR__ . "/../koneksi.php";

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($koneksi->real_escape_string($_POST['username']));
    $password = $_POST['password'];
    $level = in_array($_POST['level'], ['admin', 'user']) ? $_POST['level'] : 'user';

    // Cek duplikat username
    $cek = $koneksi->query("SELECT id FROM tb_user2 WHERE username='$username'");
    if ($cek->num_rows > 0) {
        $error = 'Username sudah digunakan!';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO tb_user2 (username, password, level) VALUES ('$username', '$hash', '$level')";
        if ($koneksi->query($sql)) {
            header("Location: ?page=user&msg=tambah");
            exit;
        } else {
            $error = 'Gagal menyimpan: ' . $koneksi->error;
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
                <h6><i class="bi bi-person-plus me-2 text-primary"></i>Tambah User</h6>
            </div>
            <div style="padding:24px;">
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>

                <form action="?page=form_tambah_user" method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Username <span class="text-danger">*</span></label>
                        <input type="text" name="username" class="form-control" required
                            value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control" required
                            placeholder="Min. 6 karakter">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Level <span class="text-danger">*</span></label>
                        <select name="level" class="form-select">
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i>Simpan
                        </button>
                        <a href="?page=user" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>