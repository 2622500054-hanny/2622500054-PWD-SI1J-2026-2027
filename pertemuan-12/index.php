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

// Kalau form dikirim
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
    <title>Pertemuan 12 - Form Kontak</title>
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

    <form method="POST" action="index.php">
        <p>
            <label>Nama:</label><br>
            <input type="text" name="nama" value="<?= htmlspecialchars($dataLama['nama']) ?>" required>
        </p>
        <p>
            <label>Email:</label><br>
            <input type="email" name="email" value="<?= htmlspecialchars($dataLama['email']) ?>" required>
        </p>
        <p>
            <label>Jenis Pesan:</label><br>
            <select name="jenis_pesan" required>
                <option value="">-- Pilih --</option>
                <option value="Saran" <?= $dataLama['jenis_pesan'] == 'Saran' ? 'selected' : '' ?>>Saran</option>
                <option value="Kritik" <?= $dataLama['jenis_pesan'] == 'Kritik' ? 'selected' : '' ?>>Kritik</option>
                <option value="Pertanyaan" <?= $dataLama['jenis_pesan'] == 'Pertanyaan' ? 'selected' : '' ?>>Pertanyaan</option>
            </select>
        </p>
        <p>
            <label>Pesan:</label><br>
            <textarea name="pesan" required><?= htmlspecialchars($dataLama['pesan']) ?></textarea>
        </p>
        <button type="submit">Kirim</button>
    </form>

    <hr>
    <h2>Daftar Kontak</h2>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Nama</th>
            <th>Email</th>
            <th>Jenis Pesan</th>
            <th>Pesan</th>
        </tr>
        <?php if (!empty($listKontak)): ?>
            <?php foreach ($listKontak as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['nama']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['jenis_pesan']) ?></td>
                <td><?= htmlspecialchars($row['pesan']) ?></td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="4">Belum ada data</td></tr>
        <?php endif; ?>
    </table>
<footer>
    <p>&copy; 2026 Hanny Arfa [2622500054]</p>
</footer>
</body>
</html>