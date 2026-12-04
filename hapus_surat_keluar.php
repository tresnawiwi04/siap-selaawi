<?php
include 'cek_login.php';
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    if ($id > 0) {
        $query = mysqli_query($koneksi, "DELETE FROM surat_keluar WHERE id = $id");

        if ($query) {
            header("Location: surat_keluar.php");
            exit;
        } else {
            echo "Gagal menghapus data.";
        }
    } else {
        echo "ID surat tidak valid.";
    }
} else {
    echo "ID surat tidak ditemukan.";
}
?>
