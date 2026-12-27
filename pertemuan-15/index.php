<?php
require 'koneksi.php';
require 'fungsi.php';

$dataEdit = null;
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $q = mysqli_query($koneksi, "SELECT * FROM tbl_kontak_2622500054 WHERE id=$id");
    $dataEdit = mysqli_fetch_assoc($q);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['minat']) && is_array($_POST['minat'])) {
        $_POST['minat'] = implode(', ', $_POST['minat']);
    }
    if (!empty($_POST['id'])) {
        $id = (int)$_POST['id'];
        $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
        $email = mysqli_real_escape_string($koneksi, $_POST['email']);
        $semester = (int)$_POST['semester'];
        $tanggal = mysqli_real_escape_string($koneksi, $_POST['tanggal']);
        $jenis = mysqli_real_escape_string($koneksi, $_POST['jenis_pesan']);
        $minat = mysqli_real_escape_string($koneksi, $_POST['minat']);
        $prodi = mysqli_real_escape_string($koneksi, $_POST['prodi']);
        $pesan = mysqli_real_escape_string($koneksi, $_POST['pesan']);
        mysqli_query($koneksi, "UPDATE tbl_kontak_2622500054 SET nama='$nama', email='$email', semester=$semester, tanggal='$tanggal', jenis_pesan='$jenis', minat='$minat', prodi='$prodi', pesan='$pesan' WHERE id=$id");
    } else {
        simpanKontak($koneksi);
    }
    header('Location: index.php#contact');
    exit;
}
$listKontak = tampilKontak($koneksi);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Profil Mahasiswa</title>
<style>
body{font-family:Arial;background:#f4f6fb;margin:20px}
h1,h2{background:#1e3a8a;color:white;padding:12px;border-radius:8px}
nav{background:#dbeafe;padding:10px;border-radius:8px}
.footer{margin-top:30px;background:#1e3a8a;color:white;text-align:center;padding:12px;border-radius:8px}
</style>
</head>
<body>
<h1>Profil Mahasiswa</h1>
<nav>
<a href="#home">Beranda</a> |
<a href="#profile">Profil</a> |
<a href="#gallery">Galeri</a> |
<a href="#contact">Kontak</a>
</nav>
<hr>

<h2 id="contact">Kontak</h2>
<form method="post">
<input type="hidden" name="id" value="<?= $dataEdit['id'] ?? '' ?>">
<p>Nama:<br><input type="text" name="nama" value="<?= htmlspecialchars($dataEdit['nama'] ?? '') ?>" required></p>
<p>Email:<br><input type="email" name="email" value="<?= htmlspecialchars($dataEdit['email'] ?? '') ?>" required></p>
<p>Semester:<br><input type="number" name="semester" value="<?= htmlspecialchars($dataEdit['semester'] ?? '') ?>" required></p>
<p>Tanggal Kunjungan:<br><input type="date" name="tanggal" value="<?= htmlspecialchars($dataEdit['tanggal'] ?? '') ?>" required></p>
<p>Jenis Pesan:<br>
<select name="jenis_pesan">
<option value="pertanyaan" <?= (($dataEdit['jenis_pesan'] ?? '')=='pertanyaan')?'selected':'' ?>>Pertanyaan</option>
<option value="saran" <?= (($dataEdit['jenis_pesan'] ?? '')=='saran')?'selected':'' ?>>Saran</option>
<option value="kritik" <?= (($dataEdit['jenis_pesan'] ?? '')=='kritik')?'selected':'' ?>>Kritik</option>
</select></p>
<p>Topik yang Diminati:<br>
<label><input type="checkbox" name="minat[]" value="HTML"> HTML</label>
<label><input type="checkbox" name="minat[]" value="CSS"> CSS</label>
<label><input type="checkbox" name="minat[]" value="JavaScript"> JavaScript</label>
<label><input type="checkbox" name="minat[]" value="PHP"> PHP</label></p>
<p>Program Studi:<br>
<select name="prodi">
<option value="SI" <?= (($dataEdit['prodi'] ?? '')=='SI')?'selected':'' ?>>SI</option>
<option value="TI" <?= (($dataEdit['prodi'] ?? '')=='TI')?'selected':'' ?>>TI</option>
</select></p>
<p>Pesan:<br><textarea name="pesan" rows="4" cols="40" required><?= htmlspecialchars($dataEdit['pesan'] ?? '') ?></textarea></p>
<button type="submit"><?= $dataEdit ? 'Update' : 'Kirim' ?></button>
</form>

<hr>
<h3>Data Kontak dari Basis Data</h3>
<?php if (!empty($listKontak)): ?>
<?php foreach ($listKontak as $row): ?>
<p><a href="index.php?id=<?= $row['id'] ?>#contact">Edit</a></p>
<p>ID: <?= htmlspecialchars($row['id']) ?><br>
Nama: <?= htmlspecialchars($row['nama']) ?><br>
Email: <?= htmlspecialchars($row['email']) ?><br>
Semester: <?= htmlspecialchars($row['semester']) ?><br>
Tanggal Kunjungan: <?= htmlspecialchars($row['tanggal']) ?><br>
Jenis Pesan: <?= htmlspecialchars($row['jenis_pesan']) ?><br>
Topik yang Diminati: <?= htmlspecialchars($row['minat']) ?><br>
Program Studi: <?= htmlspecialchars($row['prodi']) ?><br>
Pesan: <?= htmlspecialchars($row['pesan']) ?></p>
<hr>
<?php endforeach; ?>
<?php else: ?>
<p>Belum ada data kontak.</p>
<?php endif; ?>
<div class="footer">
Hanny Arfa | NIM: 2622500054
</div></body>
</html>