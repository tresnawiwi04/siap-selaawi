<?php
include 'cek_login.php';
include 'koneksi.php';

$query_masuk = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM surat_masuk");
$data_masuk = mysqli_fetch_assoc($query_masuk);
$total_masuk = $data_masuk['total'];

$query_keluar = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM surat_keluar");
$data_keluar = mysqli_fetch_assoc($query_keluar);
$total_keluar = $data_keluar['total'];

$total_surat = $total_masuk + $total_keluar;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SIAP Selaawi</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        .logo {
    display: flex;
    align-items: center;
    justify-content: flex-start;
    gap: 6px;
    font-size: 20px;
    white-space: nowrap;
    padding-left: 0;
}

.logo-kecamatan {
    width: 38px;
    height: 38px;
    object-fit: contain;
    flex-shrink: 0;
    margin: 0;
}
    </style>
</head>
<body>

<div class="sidebar">

    <div class="logo">
        <img src="assets/logokec.png"
             alt="Logo Kecamatan Selaawi"
             class="logo-kecamatan">
        SIAP SELAAWI
    </div>

    <p>Sistem Administrasi Surat</p>

    <div class="menu-label">MENU UTAMA</div>

    <a href="index.php" class="active">
        <i class="fa-solid fa-house"></i>
        Dashboard
    </a>

    <a href="surat_masuk.php">
        <i class="fa-solid fa-inbox"></i>
        Surat Masuk
    </a>

    <a href="surat_keluar.php">
        <i class="fa-solid fa-paper-plane"></i>
        Surat Keluar
    </a>

    <div class="sidebar-footer">
        <i class="fa-solid fa-circle-check"></i>
        Sistem Administrasi
        <small>Kecamatan Selaawi</small>
    </div>

</div>

<div class="main">

    <div class="topbar">
        <div>
            <span class="breadcrumb">Halaman Utama / Dashboard</span>
            <h1>Dashboard</h1>
        </div>

        <div class="topbar-info">
            <div class="topbar-icon">
                <i class="fa-regular fa-folder-open"></i>
            </div>
            <div>
                <strong>SIAP Selaawi</strong>
                <small>Administrasi Surat</small>
            </div>
        </div>
    </div>

    <div class="hero-dashboard">
        <div class="hero-content">
            <span class="hero-label">SISTEM INFORMASI ADMINISTRASI</span>

            <h2>Selamat Datang di<br>SIAP Selaawi 👋</h2>

            <p>
                Kelola pencatatan dan pengarsipan surat masuk
                serta surat keluar dengan lebih mudah,
                tertata, dan efisien.
            </p>
        </div>

        <div class="hero-icon">
            <i class="fa-solid fa-building-columns"></i>
        </div>
    </div>

    <div class="section-heading">
        <div>
            <h2>Ringkasan Administrasi</h2>
            <p>Informasi jumlah data surat yang tersimpan.</p>
        </div>
    </div>

    <div class="cards">

        <div class="card">
            <div class="stat-top">
                <div>
                    <h3>Total Surat Masuk</h3>
                    <h2><?php echo $total_masuk; ?></h2>
                    <span class="stat-description">Surat yang diterima</span>
                </div>

                <div class="stat-icon icon-blue">
                    <i class="fa-solid fa-inbox"></i>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="stat-top">
                <div>
                    <h3>Total Surat Keluar</h3>
                    <h2><?php echo $total_keluar; ?></h2>
                    <span class="stat-description">Surat yang dikirim</span>
                </div>

                <div class="stat-icon icon-green">
                    <i class="fa-solid fa-paper-plane"></i>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="stat-top">
                <div>
                    <h3>Total Seluruh Surat</h3>
                    <h2><?php echo $total_surat; ?></h2>
                    <span class="stat-description">Akumulasi data surat</span>
                </div>

                <div class="stat-icon icon-purple">
                    <i class="fa-solid fa-folder-open"></i>
                </div>
            </div>
        </div>

    </div>

    <div class="section-heading">
        <div>
            <h2>Menu Pengelolaan</h2>
            <p>Pilih layanan administrasi yang ingin dibuka.</p>
        </div>
    </div>

    <div class="quick-menu">

        <a href="surat_masuk.php" class="quick-card">
            <div class="quick-icon icon-blue">
                <i class="fa-solid fa-envelope"></i>
            </div>

            <div>
                <h3>Surat Masuk</h3>
                <p>Lihat dan kelola data surat yang diterima.</p>
            </div>

            <i class="fa-solid fa-arrow-right arrow-icon"></i>
        </a>

        <a href="surat_keluar.php" class="quick-card">
            <div class="quick-icon icon-green">
                <i class="fa-solid fa-share-from-square"></i>
            </div>

            <div>
                <h3>Surat Keluar</h3>
                <p>Lihat dan kelola data surat yang dikirim.</p>
            </div>

            <i class="fa-solid fa-arrow-right arrow-icon"></i>
        </a>

        <a href="logout.php">
            <i class="fa-solid fa-right-from-bracket"></i>
            Logout
        </a>

    </div>

    <div class="footer-dashboard">
        SIAP Selaawi · Sistem Informasi Administrasi dan Pengarsipan Surat
    </div>

</div>

</body>
</html>
