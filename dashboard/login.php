<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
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
        <h5 class="card-title mb-1">Login Sistem</h5>
        <p class="text-muted mb-3" style="font-size:0.85rem;">Login Admin</p>

        <?php if(isset($_GET['error'])): ?>
            <div class="alert alert-danger py-2" style="font-size:0.875rem;">
                <?php
                    if($_GET['error'] == 'password') echo 'Password salah!';
                    elseif($_GET['error'] == 'user') echo 'Username tidak ditemukan!';
                ?>
            </div>
        <?php endif; ?>

        <form method="post" action="proses_login.php">
            <div class="mb-2">
                <label class="form-label mb-1" style="font-size:0.875rem;">Username</label>
                <input type="text" name="username" class="form-control form-control-sm" required>
            </div>
            <div class="mb-3">
                <label class="form-label mb-1" style="font-size:0.875rem;">Password</label>
                <input type="password" name="password" class="form-control form-control-sm" required>
            </div>
            <div class="d-grid">
                <input type="submit" name="login" value="Login" class="btn btn-primary btn-sm">
            </div>
        </form>
        <hr class="my-3">
        <div class="text-center">
            <small class="text-muted">Belum punya akun? <a href="register.php">Daftar di sini</a></small>
        </div>
    </div>
</div>
</body>
</html>