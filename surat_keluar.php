
<?php
include 'cek_login.php';
include 'koneksi.php';

$cari = "";

if (isset($_GET['tanggal'])) {
    $cari = $_GET['tanggal'];
}

if ($cari != "") {
    $tanggal_aman = mysqli_real_escape_string($koneksi, $cari);

    $query = mysqli_query($koneksi, "SELECT * FROM surat_keluar
        WHERE tanggal_surat = '$tanggal_aman'
        ORDER BY tanggal_surat DESC");
} else {
    $query = mysqli_query($koneksi, "SELECT * FROM surat_keluar
        ORDER BY tanggal_surat DESC");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Keluar - SIAP Selaawi</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
    @media print {
        .sidebar,
        .topbar,
        .search-box,
        .table-toolbar,
        .action-buttons,
        .footer-dashboard,
        .popup-foto {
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

        th:last-child,
        td:last-child {
            display: none;
        }
    }

    .popup-foto {
        display: none;
        position: fixed;
        z-index: 9999;
        inset: 0;
        background: rgba(0,0,0,0.75);
        justify-content: center;
        align-items: center;
        padding: 20px;
    }

    .popup-content {
        background: white;
        padding: 15px;
        border-radius: 12px;
        max-width: 600px;
        width: 100%;
        text-align: center;
    }

    .popup-content img {
        max-width: 100%;
        max-height: 70vh;
        object-fit: contain;
        border-radius: 8px;
    }

    .tutup-foto {
        margin-top: 12px;
        padding: 9px 20px;
        border: none;
        border-radius: 6px;
        background: #142b4a;
        color: white;
        cursor: pointer;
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
            <div class="breadcrumb">Dashboard / Surat Keluar</div>
            <h1>Data Surat Keluar</h1>
        </div>

        <div class="topbar-info">
            <div class="topbar-icon">
                <i class="fas fa-file-export"></i>
            </div>
            <div>
                <strong>SIAP Selaawi</strong>
                <small>Administrasi Surat</small>
            </div>
        </div>
    </div>

    <div class="page-banner">
        <div>
            <span>PENGELOLAAN ARSIP</span>
            <h2>Data Surat Keluar</h2>
            <p>Kelola dan catat surat yang dikeluarkan Kecamatan Selaawi.</p>
        </div>

        <div class="page-banner-icon">
            <i class="fas fa-paper-plane"></i>
        </div>
    </div>

    <div class="welcome">

        <div class="table-toolbar">
            <div>
                <h3>Daftar Pencatatan Surat Keluar</h3>
                <p>Data surat keluar yang tersimpan dalam sistem.</p>
            </div>

            <div style="display:flex; gap:10px; flex-wrap:wrap;">

                <button type="button" class="btn" onclick="window.print()">
                    <i class="fas fa-print"></i> Cetak
                </button>

                <a href="tambah_surat_keluar.php" class="btn">
                    <i class="fas fa-plus"></i> Tambah Surat Keluar
                </a>

            </div>
        </div>

        <div class="search-box">
            <form method="GET" class="search-form">

                <div class="search-field">
                    <label>Cari Surat Berdasarkan Tanggal</label>

                    <input type="date" name="tanggal"
                        value="<?php echo htmlspecialchars($cari); ?>"
                        required>
                </div>

                <button type="submit">
                    <i class="fas fa-search"></i> Cari
                </button>

                <a href="surat_keluar.php" class="reset-btn">
                    <i class="fas fa-rotate-left"></i> Reset
                </a>

            </form>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nomor Surat</th>
                        <th>Tanggal Surat</th>
                        <th>Penerima</th>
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

                        <td><?php echo htmlspecialchars($data['penerima']); ?></td>

                        <td><?php echo htmlspecialchars($data['perihal']); ?></td>

                        <td><?php echo htmlspecialchars($data['keterangan']); ?></td>

                        <td>
                            <div class="action-buttons">

                                <?php if (!empty($data['foto_surat'])) { ?>
                                    <button type="button" class="edit-btn"
                                        onclick="lihatFoto('uploads/<?php echo rawurlencode(basename($data['foto_surat'])); ?>')">
                                        <i class="fas fa-image"></i> Lihat Foto
                                    </button>
                                <?php } ?>

                                <a href="edit_surat_keluar.php?id=<?php echo $data['id']; ?>"
                                    class="edit-btn">
                                    <i class="fas fa-pen"></i> Edit
                                </a>

                                <a href="hapus_surat_keluar.php?id=<?php echo $data['id']; ?>"
                                    class="delete-btn"
                                    onclick="return confirm('Yakin ingin menghapus data surat ini?')">
                                    <i class="fas fa-trash"></i> Hapus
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
                            <i class="fas fa-folder-open"></i>
                            <p>Belum ada data surat keluar.</p>
                        </td>
                    </tr>

                <?php } ?>

                </tbody>
            </table>
        </div>

    </div>

    <div class="footer-dashboard">
        SIAP Selaawi &copy; 2026 - Sistem Informasi Administrasi dan Pengarsipan Surat
    </div>

</div>

<div class="popup-foto" id="popupFoto" onclick="tutupFotoLuar(event)">
    <div class="popup-content">
        <img id="gambarSurat" src="" alt="Foto Surat Keluar">
        <br>
        <button class="tutup-foto" type="button" onclick="tutupFoto()">
            Tutup
        </button>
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
