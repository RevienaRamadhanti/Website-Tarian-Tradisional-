<?php
ob_start();
include_once __DIR__ . "/../koneksi.php";

if ($_SESSION['level'] != 'admin') {
    ob_end_clean();
    header("Location: ?page=dashboard");
    exit;
}

$error = '';
$success = '';

if (isset($_GET['msg'])) {
    if ($_GET['msg'] === 'username_ok')
        $success = "Username berhasil diubah.";
    if ($_GET['msg'] === 'password_ok')
        $success = "Password berhasil diubah.";
}

$uname = $koneksi->real_escape_string($_SESSION['username']);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_username     = trim($koneksi->real_escape_string($_POST['new_username'] ?? ''));
    $old_password     = $_POST['old_password'] ?? '';
    $new_password     = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (!empty($new_username) && $new_username !== $_SESSION['username']) {
        $check = $koneksi->query("SELECT id FROM tb_user2 WHERE username='$new_username'");
        if ($check->num_rows > 0) {
            $error = "Username sudah digunakan.";
        } else {
            $koneksi->query("UPDATE tb_user2 SET username='$new_username' WHERE username='$uname'");
            $_SESSION['username'] = $new_username;
            ob_end_clean();
            header("Location: ?page=settings&msg=username_ok");
            exit;
        }
    }

    if (empty($error) && !empty($old_password) && !empty($new_password)) {
        $usr = $koneksi->query("SELECT password FROM tb_user2 WHERE username='$uname'")->fetch_assoc();
        if (password_verify($old_password, $usr['password'])) {
            if ($new_password === $confirm_password) {
                $hashed = password_hash($new_password, PASSWORD_DEFAULT);
                $koneksi->query("UPDATE tb_user2 SET password='$hashed' WHERE username='$uname'");
                ob_end_clean();
                header("Location: ?page=settings&msg=password_ok");
                exit;
            } else {
                $error = "Konfirmasi password tidak cocok.";
            }
        } else {
            $error = "Password lama salah.";
        }
    }
}
?>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap');

    .s-wrap {
        font-family: 'Poppins', sans-serif;
        padding: 30px 36px;
        box-sizing: border-box;
        display: flex;
        justify-content: center;
    }

    .s-inner {
        width: 100%;
        max-width: 480px;
    }

    .s-alert {
        padding: 10px 16px;
        border-radius: 10px;
        font-size: 12.5px;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .s-alert.success { background: #eaf4ec; border: 1px solid #b8d9c3; color: #1d6b3a; }
    .s-alert.error   { background: #fdf0f0; border: 1px solid #f5c0be; color: #8f2020; }

    /* Profile atas */
    .s-profile {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
        margin-bottom: 28px;
    }
    .s-avatar {
        width: 72px;
        height: 72px;
        border-radius: 50%;
        background: #5c2d0e;
        color: #fff;
        font-size: 28px;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .s-profile-name {
        font-size: 15px;
        font-weight: 600;
        color: #1e1008;
    }
    .s-profile-role {
        font-size: 12px;
        color: #9a7d6a;
        margin-top: -4px;
    }

    /* Card */
    .s-card {
        background: #fff;
        border-radius: 16px;
        border: 1px solid #ede6df;
        overflow: hidden;
    }

    .s-section {
        padding: 20px 24px;
    }
    .s-section + .s-section {
        border-top: 1px solid #ede6df;
    }
    .s-section-title {
        font-size: 13px;
        font-weight: 600;
        color: #1e1008;
        margin: 0 0 2px;
    }
    .s-section-sub {
        font-size: 11.5px;
        color: #9a7d6a;
        margin: 0 0 16px;
    }

    .s-field {
        margin-bottom: 14px;
    }
    .s-field:last-child {
        margin-bottom: 0;
    }
    .s-field label {
        display: block;
        font-size: 11px;
        font-weight: 600;
        color: #7a5c40;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        margin-bottom: 6px;
    }
    .s-field input {
        width: 100%;
        box-sizing: border-box;
        padding: 10px 14px;
        border: 1px solid #ddd4cb;
        border-radius: 10px;
        font-size: 13px;
        font-family: 'Poppins', sans-serif;
        color: #1e1008;
        background: #faf7f4;
        outline: none;
        transition: border-color 0.15s, background 0.15s;
    }
    .s-field input:focus {
        border-color: #8a5c3a;
        background: #fff;
    }
    .s-field input::placeholder { color: #c0afa4; }
    .s-field input[readonly] {
        background: #f0ebe5;
        color: #9a7d6a;
        cursor: default;
        border-color: #e0d6cc;
    }

    .s-footer {
        padding: 16px 24px;
        border-top: 1px solid #ede6df;
    }
    .s-btn {
        width: 100%;
        padding: 11px;
        background: #2c1608;
        color: #f5e6d3;
        border: none;
        border-radius: 10px;
        font-size: 13px;
        font-family: 'Poppins', sans-serif;
        font-weight: 500;
        cursor: pointer;
        transition: background 0.15s;
    }
    .s-btn:hover  { background: #4a2810; }
    .s-btn:active { background: #1a0d04; }
</style>

<div class="s-wrap">
    <div class="s-inner">

        <?php if ($success): ?>
            <div class="s-alert success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="s-alert error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <!-- Profile -->
        <div class="s-profile">
            <div class="s-avatar"><?= strtoupper(substr($_SESSION['username'], 0, 1)) ?></div>
            <div class="s-profile-name"><?= htmlspecialchars($_SESSION['username']) ?></div>
            <div class="s-profile-role">Administrator</div>
        </div>

        <!-- Form -->
        <form method="POST">
            <div class="s-card">

                <!-- Ubah Username -->
                <div class="s-section">
                    <p class="s-section-title">Ubah Username</p>
                    <p class="s-section-sub">Perbarui nama akunmu</p>

                    <div class="s-field">
                        <label>Username saat ini</label>
                        <input type="text" value="<?= htmlspecialchars($_SESSION['username']) ?>" readonly>
                    </div>
                    <div class="s-field">
                        <label>Username baru</label>
                        <input type="text" name="new_username" placeholder="Masukkan username baru" autocomplete="off">
                    </div>
                </div>

                <!-- Ganti Password -->
                <div class="s-section">
                    <p class="s-section-title">Ganti Password</p>
                    <p class="s-section-sub">Jaga keamanan akunmu</p>

                    <div class="s-field">
                        <label>Password lama</label>
                        <input type="password" name="old_password" placeholder="Masukkan password lama">
                    </div>
                    <div class="s-field">
                        <label>Password baru</label>
                        <input type="password" name="new_password" placeholder="Masukkan password baru">
                    </div>
                    <div class="s-field">
                        <label>Konfirmasi password</label>
                        <input type="password" name="confirm_password" placeholder="Ulangi password baru">
                    </div>
                </div>

                <!-- Simpan -->
                <div class="s-footer">
                    <button type="submit" class="s-btn">Simpan perubahan</button>
                </div>

            </div>
        </form>

    </div>
</div>

<?php ob_end_flush(); ?>