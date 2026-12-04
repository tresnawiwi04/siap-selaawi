
<?php
include 'cek_login.php';
include 'koneksi.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    die("ID surat tidak valid.");
}

$query = mysqli_query($koneksi, "SELECT * FROM surat_masuk WHERE id = $id");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data surat tidak ditemukan.");
}

$pesan = "";

// PROSES HAPUS FOTO
if (isset($_POST['hapus_foto'])) {
    $foto_lama = $data['foto_surat'];

    $hapus = mysqli_query($koneksi, "UPDATE surat_masuk
        SET foto_surat = NULL
        WHERE id = $id");

    if ($hapus) {
        if (!empty($foto_lama)) {
            $file_lama = 'uploads/' . basename($foto_lama);

            if (file_exists($file_lama)) {
                unlink($file_lama);
            }
        }

        header("Location: edit_surat_masuk.php?id=$id&foto=hapus");
        exit;
    } else {
        $pesan = "Foto gagal dihapus.";
    }
}

// PROSES UPDATE DATA
if (isset($_POST['update'])) {
    $nomor = mysqli_real_escape_string($koneksi, $_POST['nomor_surat']);
    $tanggal = mysqli_real_escape_string($koneksi, $_POST['tanggal_surat']);
    $pengirim = mysqli_real_escape_string($koneksi, $_POST['pengirim']);
    $perihal = mysqli_real_escape_string($koneksi, $_POST['perihal']);
    $keterangan = mysqli_real_escape_string($koneksi, $_POST['keterangan']);

    $foto_lama = $data['foto_surat'];
    $foto = $foto_lama;
    $foto_baru = "";

    if (isset($_FILES['foto_surat']) && $_FILES['foto_surat']['error'] != 4) {
        $nama_asli = $_FILES['foto_surat']['name'];
        $ukuran = $_FILES['foto_surat']['size'];
        $tmp = $_FILES['foto_surat']['tmp_name'];
        $error = $_FILES['foto_surat']['error'];

        $ekstensi = strtolower(pathinfo($nama_asli, PATHINFO_EXTENSION));
        $daftar_ekstensi = ['jpg', 'jpeg', 'png', 'webp'];

        if ($error != 0) {
            $pesan = "Foto gagal diunggah.";
        } elseif (!in_array($ekstensi, $daftar_ekstensi)) {
            $pesan = "Foto harus berformat JPG, JPEG, PNG, atau WEBP.";
        } elseif ($ukuran > 5 * 1024 * 1024) {
            $pesan = "Ukuran foto maksimal 5 MB.";
        } elseif (getimagesize($tmp) === false) {
            $pesan = "File yang dipilih bukan gambar.";
        } else {
            $foto_baru = uniqid('surat_') . '.' . $ekstensi;

            if (move_uploaded_file($tmp, 'uploads/' . $foto_baru)) {
                $foto = $foto_baru;
            } else {
                $pesan = "Foto gagal disimpan ke folder uploads.";
            }
        }
    }

    if ($pesan == "") {
        $foto_aman = mysqli_real_escape_string($koneksi, $foto);

        $update = mysqli_query($koneksi, "UPDATE surat_masuk SET
            nomor_surat = '$nomor',
            tanggal_surat = '$tanggal',
            pengirim = '$pengirim',
            perihal = '$perihal',
            keterangan = '$keterangan',
            foto_surat = '$foto_aman'
            WHERE id = $id");

        if ($update) {
            if ($foto_baru != "" && !empty($foto_lama)) {
                $file_lama = 'uploads/' . basename($foto_lama);

                if (file_exists($file_lama)) {
                    unlink($file_lama);
                }
            }

            header("Location: surat_masuk.php");
            exit;
        } else {
            if ($foto_baru != "" && file_exists('uploads/' . $foto_baru)) {
                unlink('uploads/' . $foto_baru);
            }

            $pesan = "Gagal mengubah data: " . mysqli_error($koneksi);
        }
    }
}

// AMBIL DATA TERBARU
$query = mysqli_query($koneksi, "SELECT * FROM surat_masuk WHERE id = $id");
$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Surat Masuk - SIAP Selaawi</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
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

    .hapus-foto-btn {
        background: #dc3545;
        color: white;
        border: none;
        padding: 9px 15px;
        border-radius: 6px;
        cursor: pointer;
        margin-left: 5px;
    }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="logo">SIAP SELAAWI</div>
    <p>Sistem Administrasi Surat</p>

    <div class="menu-label">MENU UTAMA</div>

    <a href="index.php">
        <i class="fas fa-house"></i> Dashboard
    </a>

    <a href="surat_masuk.php" class="active">
        <i class="fas fa-envelope"></i> Surat Masuk
    </a>

    <a href="surat_keluar.php">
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
            <div class="breadcrumb">Dashboard / Surat Masuk / Edit Data</div>
            <h1>Edit Surat Masuk</h1>
        </div>

        <div class="topbar-info">
            <div class="topbar-icon">
                <i class="fas fa-file-pen"></i>
            </div>
            <div>
                <strong>SIAP Selaawi</strong>
                <small>Administrasi Surat</small>
            </div>
        </div>
    </div>

    <div class="page-banner">
        <div>
            <span>PEMBARUAN DATA</span>
            <h2>Edit Data Surat Masuk</h2>
            <p>Perbarui informasi surat yang sudah tersimpan dalam sistem.</p>
        </div>

        <div class="page-banner-icon">
            <i class="fas fa-pen-to-square"></i>
        </div>
    </div>

    <div class="welcome">

        <div class="table-toolbar">
            <div>
                <h3>Formulir Edit Surat Masuk</h3>
                <p>Ubah informasi yang diperlukan, kemudian simpan perubahan.</p>
            </div>
        </div>

        <?php if ($pesan != "") { ?>
            <p style="color:red;">
                <?php echo htmlspecialchars($pesan); ?>
            </p>
        <?php } ?>

        <?php if (isset($_GET['foto']) && $_GET['foto'] == 'hapus') { ?>
            <p style="color:green;">Foto surat berhasil dihapus.</p>
        <?php } ?>

        <form method="POST" enctype="multipart/form-data">

            <label>Nomor Surat</label>
            <input type="text" name="nomor_surat"
                value="<?php echo htmlspecialchars($data['nomor_surat']); ?>"
                required>

            <label>Tanggal Surat</label>
            <input type="date" name="tanggal_surat"
                value="<?php echo htmlspecialchars($data['tanggal_surat']); ?>"
                required>

            <label>Pengirim</label>
            <input type="text" name="pengirim"
                value="<?php echo htmlspecialchars($data['pengirim']); ?>"
                required>

            <label>Perihal</label>
            <input type="text" name="perihal"
                value="<?php echo htmlspecialchars($data['perihal']); ?>"
                required>

            <label>Keterangan</label>
            <textarea name="keterangan" rows="4"><?php echo htmlspecialchars($data['keterangan']); ?></textarea>

            <label>Foto Surat Saat Ini</label>

            <?php if (!empty($data['foto_surat'])) { ?>
                <p>
                    <button type="button" class="edit-btn"
                        onclick="lihatFoto('uploads/<?php echo rawurlencode(basename($data['foto_surat'])); ?>')">
                        <i class="fas fa-image"></i> Lihat Foto Saat Ini
                    </button>

                    <button type="submit" name="hapus_foto"
                        class="hapus-foto-btn"
                        formnovalidate
                        onclick="return confirm('Yakin ingin menghapus foto surat ini?')">
                        <i class="fas fa-trash"></i> Hapus Foto
                    </button>
                </p>
            <?php } else { ?>
                <p>Belum ada foto surat.</p>
            <?php } ?>

            <label>Ganti Foto Surat (Opsional)</label>
            <input type="file" name="foto_surat"
                accept=".jpg,.jpeg,.png,.webp">

            <small>Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.</small>

            <br><br>

            <button type="submit" name="update">
                <i class="fas fa-save"></i> Simpan Perubahan
            </button>

            <a href="surat_masuk.php" class="reset-btn">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>

        </form>

    </div>

    <div class="footer-dashboard">
        SIAP Selaawi &copy; 2026 - Sistem Informasi Administrasi dan Pengarsipan Surat
    </div>

</div>

<div class="popup-foto" id="popupFoto" onclick="tutupFotoLuar(event)">
    <div class="popup-content">
        <img id="gambarSurat" src="" alt="Foto Surat Masuk">
        <br>
        <button type="button" class="tutup-foto" onclick="tutupFoto()">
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
