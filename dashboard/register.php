<!DOCTYPE html>
<html>
<head>
    <title>Register User</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { background: #f0f2f5; }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 16px rgba(0,0,0,0.08);
        }
        .card-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: #333;
        }
        .btn-primary { background: #2D1E17; border-color: #2D1E17; }
        .btn-primary:hover { background: #2D1E17; border-color: #2D1E17; }
    </style>
</head>
<body>
<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="card p-4" style="width:380px;">
        <h5 class="card-title mb-1">Daftar Akun</h5>
        <p class="text-muted mb-3" style="font-size:0.85rem;">Daftar Admin</p>

<?php
include "koneksi.php";

if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $level    = "user";

    $cek = $koneksi->prepare("SELECT * FROM tb_user2 WHERE username=?");
    $cek->bind_param("s", $username);
    $cek->execute();
    $result = $cek->get_result();

    if ($result->num_rows > 0) {
        echo "<div class='alert alert-warning py-2' style='font-size:0.875rem;'>Username sudah digunakan!</div>";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $koneksi->prepare("INSERT INTO tb_user2 (username, password, level) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $hash, $level);
        if ($stmt->execute()) {
            echo "<div class='alert alert-success py-2' style='font-size:0.875rem;'>Register berhasil! <a href='login.php'>Login sekarang</a></div>";
        } else {
            echo "<div class='alert alert-danger py-2' style='font-size:0.875rem;'>Register gagal!</div>";
        }
    }
}
?>

        <form method="post" action="">
            <div class="mb-2">
                <label class="form-label mb-1" style="font-size:0.875rem;">Username</label>
                <input type="text" name="username" class="form-control form-control-sm" required>
            </div>
            <div class="mb-3">
                <label class="form-label mb-1" style="font-size:0.875rem;">Password</label>
                <input type="password" name="password" class="form-control form-control-sm" required>
            </div>
            <div class="d-grid">
                <input type="submit" name="submit" value="Daftar" class="btn btn-primary btn-sm">
            </div>
        </form>
        <hr class="my-3">
        <div class="text-center">
            <small class="text-muted">Sudah punya akun? <a href="login.php">Login di sini</a></small>
        </div>
    </div>
</div>
</body>
</html>