<?php
session_start();

// Jika file ini dibuka langsung untuk proses login
if (basename($_SERVER['PHP_SELF']) == 'cek_login.php') {

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        include 'koneksi.php';

        $username = $_POST['username'];
        $password = $_POST['password'];

        $query = mysqli_prepare($koneksi,
            "SELECT * FROM petugas WHERE username = ?"
        );

        mysqli_stmt_bind_param($query, "s", $username);
        mysqli_stmt_execute($query);

        $hasil = mysqli_stmt_get_result($query);
        $data = mysqli_fetch_assoc($hasil);

        if ($data && password_verify($password, $data['password'])) {

            $_SESSION['login'] = true;
            $_SESSION['username'] = $data['username'];

            header("Location: index.php");
            exit;

        } else {
            header("Location: login.php?error=1");
            exit;
        }

    } else {
        header("Location: login.php");
        exit;
    }

// Jika file ini dipanggil dari halaman lain
} else {

    if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
        header("Location: login.php");
        exit;
    }

}
?>