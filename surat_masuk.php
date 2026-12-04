
<?php
include 'cek_login.php';
include 'koneksi.php';

$tanggal = isset($_GET['tanggal']) ? $_GET['tanggal'] : '';

if ($tanggal != '') {
    $tanggal_aman = mysqli_real_escape_string($koneksi, $tanggal);

    $query = mysqli_query($koneksi, "SELECT * FROM surat_masuk
        WHERE tanggal_surat = '$tanggal_aman'
        ORDER BY tanggal_surat DESC");
} else {
    $query = mysqli_query($koneksi, "SELECT * FROM surat_masuk
        ORDER BY tanggal_surat DESC");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Masuk - SIAP Selaawi</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
    /* Pop-up Foto */
    .popup-foto {
        display: none;
        position: fixed;
        z-index: 9999;
        inset: 0;
        background: rgba(0, 0, 0, 0.7);
        justify-content: center;
        align-items: center;
        padding: 20px;
    }

    .popup-content {
        background: white;
        padding: 20px;
        border-radius: 12px;
        max-width: 650px;
        width: 100%;
        text-align: center;
    }

    .popup-content img {
        max-width: 100%;
        max-height: 70vh;
        object-fit: contain;
        margin-top: 15px;
    }

    .tutup-popup {
        float: right;
        border: none;
        background: #dc3545;
        color: white;
        padding: 8px 12px;
        border-radius: 6px;
        cursor: pointer;
    }

    @media print {
        .sidebar, .topbar, .search-box, .table-toolbar,
        .action-buttons, .footer-dashboard, .popup-foto {
            display: none !important;
        }

        .main {
            margin: 0;
            padding: 10px;
        }

        .welcome {
            box-shadow: none;
            border: none;
        }

        body {
            background: white;
        }

        table {
            width: 100%;
            font-size: 11px;
        }

        th:last-child, td:last-child {
            display: none;
        }
    }
    </style>
</head>

<body>

<div class="sidebar">
    <div class="logo">
        <i class="fa-solid fa-landmark"></i>
        SIAP SELAAWI
    </div>

    <p>Sistem Administrasi Surat</p>
    <div class="menu-label">MENU UTAMA</div>

    <a href="index.php"><i class="fa-solid fa-house"></i> Dashboard</a>
    <a href="surat_masuk.php" class="active"><i class="fa-solid fa-envelope"></i> Surat Masuk</a>
    <a href="surat_keluar.php"><i class="fa-solid fa-paper-plane"></i> Surat Keluar</a>

    <div class="sidebar-footer">
        <i class="fa-solid fa-circle-check"></i>
        Sistem Administrasi
        <small>Kecamatan Selaawi</small>
    </div>
</div>

<div class="main">

    <div class="topbar">
        <div>
            <span class="breadcrumb">Halaman Utama / Administrasi</span>
            <h1>Data Surat Masuk</h1>
        </div>
    </div>

    <div class="page-banner">
        <div>
            <span>ADMINISTRASI SURAT</span>
            <h2>Pengelolaan Surat Masuk</h2>
            <p>Catat, cari, dan kelola surat yang diterima Kecamatan Selaawi.</p>
        </div>

        <div class="page-banner-icon">
            <i class="fa-solid fa-envelope-open-text"></i>
        </div>
    </div>

    <div class="section-heading">
        <div>
            <h2>Daftar Surat Masuk</h2>
            <p>Informasi surat yang telah dicatat dalam sistem.</p>
        </div>
    </div>

    <div class="welcome">

        <div class="table-toolbar">
            <div>
                <h3>Data Arsip Surat</h3>
                <p>Kelola seluruh catatan surat masuk.</p>
            </div>

            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                <button type="button" class="btn" onclick="window.print()">
                    <i class="fa-solid fa-print"></i> Cetak
                </button>

                <a href="tambah_surat_masuk.php" class="btn">
                    <i class="fa-solid fa-plus"></i> Tambah Surat
                </a>
            </div>
        </div>

        <div class="search-box">
            <form method="GET" class="search-form">
                <div class="search-field">
                    <label for="tanggal">Cari berdasarkan tanggal surat</label>
                    <input type="date" id="tanggal" name="tanggal"
                        value="<?php echo htmlspecialchars($tanggal); ?>" required>
                </div>

                <button type="submit">
                    <i class="fa-solid fa-magnifying-glass"></i> Cari
                </button>

                <a href="surat_masuk.php" class="reset-btn">
                    <i class="fa-solid fa-rotate-left"></i> Reset
                </a>
            </form>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nomor Surat</th>
                        <th>Tanggal</th>
                        <th>Pengirim</th>
                        <th>Perihal</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $no = 1;

                    if (mysqli_num_rows($query) > 0) {
                        while ($data = mysqli_fetch_assoc($query)) {
                    ?>

                    <tr>
                        <td><?php echo $no++; ?></td>

                        <td>
                            <strong class="nomor-surat">
                                <?php echo htmlspecialchars($data['nomor_surat']); ?>
                            </strong>
                        </td>

                        <td><?php echo htmlspecialchars($data['tanggal_surat']); ?></td>
                        <td><?php echo htmlspecialchars($data['pengirim']); ?></td>
                        <td><?php echo htmlspecialchars($data['perihal']); ?></td>
                        <td><?php echo htmlspecialchars($data['keterangan']); ?></td>

                        <td>
                            <div class="action-buttons">

                                <?php if (!empty($data['foto_surat'])) { ?>
                                    <a class="edit-btn" href="#"
                                       onclick="lihatFoto('uploads/<?php echo rawurlencode(basename($data['foto_surat'])); ?>'); return false;">
                                        <i class="fa-solid fa-image"></i>
                                        Lihat Foto
                                    </a>
                                <?php } ?>

                                <a class="edit-btn"
                                   href="edit_surat_masuk.php?id=<?php echo $data['id']; ?>">
                                    <i class="fa-solid fa-pen"></i> Edit
                                </a>

                                <a class="delete-btn"
                                   href="hapus_surat_masuk.php?id=<?php echo $data['id']; ?>"
                                   onclick="return confirm('Yakin ingin menghapus data surat ini?')">
                                    <i class="fa-solid fa-trash"></i> Hapus
                                </a>

                            </div>
                        </td>
                    </tr>

                    <?php
                        }
                    } else {
                    ?>

                    <tr>
                        <td colspan="7" class="empty-data">
                            <i class="fa-regular fa-folder-open"></i>
                            <p>Belum ada data surat masuk.</p>
                        </td>
                    </tr>

                    <?php } ?>
                </tbody>
            </table>
        </div>

    </div>

    <div class="footer-dashboard">
        SIAP Selaawi · Sistem Informasi Administrasi dan Pengarsipan Surat
    </div>

</div>

<!-- Pop-up Foto Surat -->
<div class="popup-foto" id="popupFoto" onclick="tutupFotoLuar(event)">
    <div class="popup-content">
        <button class="tutup-popup" onclick="tutupFoto()">
            <i class="fa-solid fa-xmark"></i> Tutup
        </button>

        <h3>Foto Surat Masuk</h3>

        <img id="gambarSurat" src="" alt="Foto Surat">
    </div>
</div>

<script>
function lihatFoto(foto) {
    document.getElementById('gambarSurat').src = foto;
    document.getElementById('popupFoto').style.display = 'flex';
}

function tutupFoto() {
    document.getElementById('popupFoto').style.display = 'none';
    document.getElementById('gambarSurat').src = '';
}

function tutupFotoLuar(event) {
    if (event.target.id === 'popupFoto') {
        tutupFoto();
    }
}
</script>

</body>
</html>
