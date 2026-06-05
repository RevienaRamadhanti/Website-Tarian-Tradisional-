<?php
session_start();
include "koneksi.php";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $koneksi->prepare("SELECT * FROM tb_user2 WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $data   = $result->fetch_assoc();

    if ($data) {
        if (password_verify($password, $data['password'])) {
            // Destroy session lama dulu sebelum set yang baru
            session_unset();
            session_destroy();
            session_start();

            $_SESSION['id_user']  = $data['id'];       // ← dipindah ke sini
            $_SESSION['username'] = $data['username'];
            $_SESSION['level']    = $data['level'];

            header("Location: index.php");
            exit();
        } else {
            header("Location: login.php?error=password");
            exit();
        }
    } else {
        header("Location: login.php?error=user");
        exit();
    }
}
?>