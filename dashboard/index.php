<?php
ob_start();
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

if ($_SESSION['level'] == 'admin') {
    $allowed = [
        'dashboard',
        'berita',
        'user',
        'laporan_user',
        'settings',          
        'form_tambah_berita',
        'form_edit_berita',
        'detail_berita',
        'form_tambah_user',
        'form_edit_user',
        'detail_user'
    ];
} else {
    $allowed = ['dashboard', 'berita', 'detail_berita', 'settings'];
}

if (!in_array($page, $allowed)) {
    $page = 'dashboard';
}
?>

<?php include 'templates/header.php'; ?>
<?php include 'templates/sidebar.php'; ?>

<div class="main">
    <div class="content">
        <?php include "pages/$page.php"; ?>
    </div>

    <?php include 'templates/footer.php'; ?>
</div>