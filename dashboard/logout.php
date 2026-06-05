<?php
session_start();
session_unset();
session_destroy();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Logout</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { background: #f0f2f5; }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 16px rgba(0,0,0,0.08);
        }
    </style>
    <meta http-equiv="refresh" content="2;url=login.php">
</head>
<body>
<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="card p-4 text-center" style="width:340px;">
        <h5 class="mt-2 mb-1">Anda telah logout</h5>
        <p class="text-muted mb-3" style="font-size:0.85rem;">Mengalihkan ke halaman login...</p>
        <a href="login.php" class="btn btn-sm btn-outline-secondary">Login Kembali</a>
    </div>
</div>
</body>
</html>