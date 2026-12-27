<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();
require "koneksi.php";
require "fungsi.php";

// Ambil pesan flash
$pesanError = $_SESSION['error'] ?? '';
$pesanSukses = $_SESSION['sukses'] ?? '';
unset($_SESSION['error'], $_SESSION['sukses']);

// Data lama kalau gagal isi form
$dataLama = $_SESSION['data_lama'] ?? [
    "nama" => "",
    "email" => "",
    "jenis_pesan" => "",
    "pesan" => ""
];
unset($_SESSION['data_lama']);

// ===== P13: Menerima dan memvalidasi ID record melalui GET =====
$pesanEdit = "";
$dataEdit = null;
if (isset($_GET["id"])) {
    $idInput = is_string($_GET["id"]) ? trim($_GET["id"]) : "";

    // P13: Validasi ID sebagai bilangan bulat positif
    $idValid = filter_var($idInput, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);

    if ($idValid === false) {
        $pesanEdit = "ID data tidak valid.";
    } else {
        // P13: Mengambil satu record berdasarkan ID (Prepared Statement)
        $sqlEdit = "SELECT * FROM tbl_kontak_2622500054 WHERE id = ?";
        $stmtEdit = mysqli_prepare($koneksi, $sqlEdit);

        if (!$stmtEdit) {
            $pesanEdit = "Kueri pengambilan data gagal disiapkan.";
        } else {
            mysqli_stmt_bind_param($stmtEdit, "i", $idValid);

            if (!mysqli_stmt_execute($stmtEdit)) {
                $pesanEdit = "Kueri pengambilan data gagal dijalankan.";
            } else {
                $hasilEdit = mysqli_stmt_get_result($stmtEdit);
                if ($hasilEdit === false) {
                    $pesanEdit = "Hasil pengambilan data gagal dibaca.";
                } else {
                    $dataEdit = mysqli_fetch_assoc($hasilEdit);
                    if ($dataEdit === null) {
                        $pesanEdit = "Data dengan ID tersebut tidak ditemukan.";
                    } else {
                        $pesanEdit = "Data berhasil ditemukan.";
                    }
                    mysqli_free_result($hasilEdit);
                }
            }
            mysqli_stmt_close($stmtEdit);
        }
    }
}

// ===== P13: Menentukan mode formulir dan sumber nilai =====
$modeEdit = isset($_GET["id"]);
$recordDitemukan = ($dataEdit !== null);
$nilaiForm = $recordDitemukan ? $dataEdit : $dataLama;
$nilaiForm["jenis_pesan"] = ucfirst(strtolower($nilaiForm["jenis_pesan"] ?? ""));


// Kalau form dikirim (hanya mode tambah, mode edit dicegah di HTML)
if (isPost()) {
    $data = [
        "nama" => bersihkan($_POST['nama'] ?? ''),
        "email" => bersihkan($_POST['email'] ?? ''),
        "jenis_pesan" => bersihkan($_POST['jenis_pesan'] ?? ''),
        "pesan" => bersihkan($_POST['pesan'] ?? '')
    ];

    $errors = validasiKontak($data);

    if (!empty($errors)) {
        $_SESSION['error'] = implode("<br>", $errors);
        $_SESSION['data_lama'] = $data;
        header("Location: index.php");
        exit;
    }

    if (simpanKontak($koneksi, $data)) {
        $_SESSION['sukses'] = "Pesan berhasil disimpan!";
    } else {
        $_SESSION['error'] = "Gagal menyimpan pesan!";
        $_SESSION['data_lama'] = $data;
    }
    header("Location: index.php");
    exit;
}

$listKontak = tampilKontak($koneksi);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pertemuan 13 - Form Kontak</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <div class="header-top">
        <h1>Profil Mahasiswa</h1>
        <p>Selamat datang di website profil saya.</p>
    </div>
    <nav>
        <ul>
            <li><a href="#beranda">Beranda</a></li>
            <li><a href="#tentang">Tentang</a></li>
            <li><a href="#kontak">Kontak</a></li>
        </ul>
    </nav>
</header>
    <h1>Form Kontak</h1>

    <?php if ($pesanError): ?>
        <p style="color:red; background:#ffe0e0; padding:10px;"><?= $pesanError ?></p>
    <?php endif; ?>

    <?php if ($pesanSukses): ?>
        <p style="color:green; background:#d9ffd9; padding:10px;"><?= $pesanSukses ?></p>
    <?php endif; ?>

    <?php if (isset($_GET["id"])): ?>
        <p style="background:#fff3cd; padding:10px;"><?= bersihkan($pesanEdit); ?></p>
    <?php endif; ?>

    <!-- P13: id="contact" biar link Edit loncat ke sini -->
    <form id="contact" method="POST" action="index.php" <?= $modeEdit ? 'onsubmit="return false;"' : '' ?>>
        <p>
            <label>Nama:</label><br>
            <input type="text" name="nama" value="<?= htmlspecialchars($nilaiForm['nama'] ?? '') ?>" required>
        </p>
        <p>
            <label>Email:</label><br>
            <input type="email" name="email" value="<?= htmlspecialchars($nilaiForm['email'] ?? '') ?>" required>
        </p>
        <p>
            <label>Jenis Pesan:</label><br>
            <select name="jenis_pesan" required>
                <option value="">-- Pilih --</option>
                <option value="Saran" <?= ($nilaiForm['jenis_pesan'] ?? '') == 'Saran' ? 'selected' : '' ?>>Saran</option>
                <option value="Kritik" <?= ($nilaiForm['jenis_pesan'] ?? '') == 'Kritik' ? 'selected' : '' ?>>Kritik</option>
                <option value="Pertanyaan" <?= ($nilaiForm['jenis_pesan'] ?? '') == 'Pertanyaan' ? 'selected' : '' ?>>Pertanyaan</option>
            </select>
        </p>
        <p>
            <label>Pesan:</label><br>
            <textarea name="pesan" required><?= htmlspecialchars($nilaiForm['pesan'] ?? '') ?></textarea>
        </p>
        <?php if ($modeEdit): ?>
            <p>Formulir edit sedang dalam tahap penyajian data. Penyimpanan perubahan akan diterapkan pada P14.</p>
        <?php else: ?>
            <button type="submit">Kirim</button>
        <?php endif; ?>
    </form>

    <hr>
    <h2>Daftar Kontak</h2>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Jenis Pesan</th>
            <th>Pesan</th>
            <th>Aksi</th>
        </tr>
        <?php if (!empty($listKontak)): ?>
            <?php foreach ($listKontak as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['id']) ?></td>
                <td><?= htmlspecialchars($row['nama']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['jenis_pesan']) ?></td>
                <td><?= htmlspecialchars($row['pesan']) ?></td>
                <!-- P13: Tautan Edit -->
                <td><a href="index.php?id=<?= htmlspecialchars($row['id']); ?>#contact">Edit</a></td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="6">Belum ada data</td></tr>
        <?php endif; ?>
    </table>
</body>
</html>