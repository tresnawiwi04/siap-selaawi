<?php
include 'cek_login.php';
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $nomor = mysqli_real_escape_string($koneksi, $_POST['nomor_surat']);
    $tanggal = mysqli_real_escape_string($koneksi, $_POST['tanggal_surat']);
    $penerima = mysqli_real_escape_string($koneksi, $_POST['penerima']);
    $perihal = mysqli_real_escape_string($koneksi, $_POST['perihal']);
    $keterangan = mysqli_real_escape_string($koneksi, $_POST['keterangan']);

    $foto = "";

    if (isset($_FILES['foto_surat']) && $_FILES['foto_surat']['error'] != 4) {
        $nama_asli = $_FILES['foto_surat']['name'];
        $ukuran = $_FILES['foto_surat']['size'];
        $tmp = $_FILES['foto_surat']['tmp_name'];
        $error = $_FILES['foto_surat']['error'];

        $ekstensi = strtolower(pathinfo($nama_asli, PATHINFO_EXTENSION));
        $daftar_ekstensi = ['jpg', 'jpeg', 'png', 'webp'];

        if ($error != 0) {
            die("Foto gagal diunggah.");
        } elseif (!in_array($ekstensi, $daftar_ekstensi)) {
            die("Foto harus berformat JPG, JPEG, PNG, atau WEBP.");
        } elseif ($ukuran > 5 * 1024 * 1024) {
            die("Ukuran foto maksimal 5 MB.");
        } elseif (getimagesize($tmp) === false) {
            die("File yang dipilih bukan gambar.");
        } else {
            $foto = uniqid('surat_') . '.' . $ekstensi;

            if (!move_uploaded_file($tmp, 'uploads/' . $foto)) {
                die("Foto gagal disimpan ke folder uploads.");
            }
        }
    }

    $foto_aman = mysqli_real_escape_string($koneksi, $foto);

    $query = "INSERT INTO surat_keluar
    (nomor_surat, tanggal_surat, penerima, perihal, keterangan, foto_surat)
    VALUES ('$nomor', '$tanggal', '$penerima', '$perihal', '$keterangan', '$foto_aman')";

    if (mysqli_query($koneksi, $query)) {
        header("Location: surat_keluar.php");
        exit;
    } else {
        if ($foto != "" && file_exists('uploads/' . $foto)) {
            unlink('uploads/' . $foto);
        }
        echo "Gagal menyimpan data: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Surat Keluar - SIAP Selaawi</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>

<div class="sidebar">
    <div class="logo">SIAP SELAAWI</div>
    <p>Sistem Administrasi Surat</p>

    <div class="menu-label">MENU UTAMA</div>

    <a href="index.php">
        <i class="fas fa-house"></i> Dashboard
    </a>

    <a href="surat_masuk.php">
        <i class="fas fa-envelope"></i> Surat Masuk
    </a>

    <a href="surat_keluar.php" class="active">
        <i class="fas fa-paper-plane"></i> Surat Keluar
    </a>

    <div class="sidebar-footer">
        <i class="fas fa-circle-check"></i> Sistem Administrasi
        <small>SIAP Selaawi</small>
    </div>
</div>

<div class="main">

    <div class="topbar">
        <div>
            <div class="breadcrumb">Dashboard / Surat Keluar / Tambah Data</div>
            <h1>Tambah Surat Keluar</h1>
        </div>

        <div class="topbar-info">
            <div class="topbar-icon">
                <i class="fas fa-file-circle-plus"></i>
            </div>
            <div>
                <strong>SIAP Selaawi</strong>
                <small>Administrasi Surat</small>
            </div>
        </div>
    </div>

    <div class="page-banner">
        <div>
            <span>FORMULIR ADMINISTRASI</span>
            <h2>Tambah Data Surat Keluar</h2>
            <p>Lengkapi informasi surat untuk menyimpan data ke dalam sistem.</p>
        </div>

        <div class="page-banner-icon">
            <i class="fas fa-paper-plane"></i>
        </div>
    </div>

    <div class="welcome">

        <div class="table-toolbar">
            <div>
                <h3>Formulir Surat Keluar</h3>
                <p>Pastikan informasi surat sudah diisi dengan benar.</p>
            </div>
        </div>

        <form method="POST" enctype="multipart/form-data">

            <label>Nomor Surat</label>
            <input type="text" name="nomor_surat"
                placeholder="Masukkan nomor surat" required>

            <label>Tanggal Surat</label>
            <input type="date" name="tanggal_surat" required>

            <label>Penerima</label>
            <input type="text" name="penerima"
                placeholder="Masukkan nama penerima" required>

            <label>Perihal</label>
            <input type="text" name="perihal"
                placeholder="Masukkan perihal surat" required>

            <label>Keterangan</label>
            <textarea name="keterangan" rows="4"
                placeholder="Masukkan keterangan tambahan"></textarea>

            <label>Foto Surat (Opsional)</label>
            <input type="file" name="foto_surat"
                accept=".jpg,.jpeg,.png,.webp">

            <small>Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.</small>

            <br><br>

            <button type="submit" name="simpan">
                <i class="fas fa-save"></i> Simpan Surat
            </button>

            <a href="surat_keluar.php" class="reset-btn">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>

        </form>

    </div>

    <div class="footer-dashboard">
        SIAP Selaawi &copy; 2026 - Sistem Informasi Administrasi dan Pengarsipan Surat
    </div>

</div>

</body>
</html>
