<?php
require "koneksi.php";

$edit = null;
if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    $q = mysqli_query($koneksi, "SELECT * FROM tbl_kontak_2622500054 WHERE id = $id");
    $edit = mysqli_fetch_assoc($q);
}
// P15: proses DELETE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'hapus') {
    $idHapus = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
    if ($idHapus !== false) {
        $stmtDelete = mysqli_prepare($koneksi, "DELETE FROM tbl_kontak_2622500054 WHERE id = ?");
        mysqli_stmt_bind_param($stmtDelete, "i", $idHapus);
        mysqli_stmt_execute($stmtDelete);
        mysqli_stmt_close($stmtDelete);
    }
    header("Location: index.php#contact");
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $semester = (int) $_POST['semester'];
    $tanggal = mysqli_real_escape_string($koneksi, $_POST['tanggal']);
    $jenis = mysqli_real_escape_string($koneksi, $_POST['jenis_pesan'] ?? '');
    $minat = mysqli_real_escape_string($koneksi, implode(", ", $_POST['minat'] ?? []));
    $prodi = mysqli_real_escape_string($koneksi, $_POST['prodi']);
    $pesan = mysqli_real_escape_string($koneksi, $_POST['pesan']);

    if (!empty($_POST['id'])) {
        $id = (int) $_POST['id'];
        mysqli_query($koneksi, "UPDATE tbl_kontak_2622500054 SET
            nama='$nama', email='$email', semester=$semester,
            tanggal='$tanggal', jenis_pesan='$jenis', minat='$minat',
            prodi='$prodi', pesan='$pesan' WHERE id=$id");
    } else {
        mysqli_query($koneksi, "INSERT INTO tbl_kontak_2622500054
            (nama, email, semester, tanggal, jenis_pesan, minat, prodi, pesan)
            VALUES ('$nama','$email',$semester,'$tanggal','$jenis','$minat','$prodi','$pesan')");
    }
    header("Location: index.php");
    exit;
}

$data = mysqli_query($koneksi, "SELECT * FROM tbl_kontak_2622500054 ORDER BY id ASC");
$minatEdit = $edit ? array_map('trim', explode(",", $edit['minat'])) : [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kontak</title>
<style>
* { box-sizing: border-box; }
body { font-family: Arial, sans-serif; margin: 0; background: #fff; color: #444; }
.wrap { max-width: 1100px; margin: 0 auto; padding: 25px; }
h1 { font-size: 20px; border-bottom: 1px solid #ccc; padding-bottom: 10px; }
h2 { font-size: 16px; margin-top: 30px; }
form { border-left: 2px solid #8a9bb5; padding-left: 25px; max-width: 700px; }
label.judul { display: block; font-weight: bold; font-size: 13px; margin: 16px 0 6px; }
input[type=text], input[type=email], input[type=number],
input[type=date], select, textarea {
    width: 100%; padding: 9px; border: 1px solid #ccc; border-radius: 3px;
}
textarea { min-height: 80px; }
button, .btn {
    background: #8a9bb5; color: white; border: none; padding: 8px 22px;
    border-radius: 3px; cursor: pointer; text-decoration: none;
    display: inline-block; font-size: 13px; margin-top: 18px;
}
.kartu-wrap {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 18px; margin-top: 15px;
}
.kartu { border: 1px solid #e3e3e3; padding: 18px; font-size: 13px; line-height: 1.7; }
.kartu .btn { margin: 8px 0; padding: 5px 16px; }
footer {
    background: #8a9bb5; color: white; text-align: center;
    padding: 12px; font-size: 13px; margin-top: 40px;
}
img { width: 200px; height: auto; border-radius: 12px; }
.btn-edit,.btn-delete{display:inline-block;padding:6px 14px;border:none;border-radius:8px;color:white;font-size:13px;text-decoration:none;cursor:pointer}
.btn-edit{background:#f59e0b}
.btn-delete{background:#ef4444}
.kartu form{display:inline;border:none;margin-left:6px}
</style>

</head>
<body>
    <?php
$nama = "Hanny Arfa";
$nim = "2622500054";
$prodi = "Sistem Informasi";
$semester = 1;
$sisa = 8 - $semester;
$ipk = 3.7;
$status = "Aktif";
?>
<header>
  <h1>Profil Mahasiswa</h1>
  <nav>
    <a href="#beranda">Beranda</a>
    <a href="#tentang">Tentang</a>
    <a href="#kontak">Kontak</a>
  </nav>
</header>

<section id="beranda" class="profil">
  <img src="img/foto_profil.jpeg" alt="Foto Profil" class="foto">
  <div>
    <h2>Selamat Datang</h2>
    <p>Halo, saya <?= $nama ?>. Saya sedang mempelajari mata kuliah Pemrograman Web Dasar pada tahun akademik 2026/2027.</p>
  </div>
</section>

<section id="tentang" class="tentang">
  <h2>Tentang Saya</h2>
  <h3>Profil Singkat</h3>
  <ul>
    <li>Nama: <?= $nama ?></li>
    <li>NIM: <?= $nim ?></li>
    <li>Program Studi: <?= $prodi ?></li>
    <li>Status Mahasiswa: <?= $status ?></li>
    <li>Semester: <?= $semester ?></li>
    <li>Sisa Semester: <?= $sisa ?></li>
    <li>IPK: <?= number_format($ipk, 2, ',', '.') ?></li>
  </ul>

  <h3>Target Belajar</h3>
  <ol>
  <?php for ($i = 1; $i <= 5; $i++) { ?>
    <li>Target belajar ke-<?= $i ?></li>
  <?php } ?>
  </ol>

  <h3>Teknologi Web yang Dipelajari</h3>
  <ul>
    <li>HTML</li>
    <li>CSS</li>
    <li>JavaScript</li>
    <li>PHP</li>
    <li>MySQL</li>
  </ul>
</section>
<div class="wrap">

<h1>Kontak</h1>
<p style="font-size:13px">Kunjungi <a href="#">profil GitHub saya</a></p>

<h2><?= $edit ? "Formulir Edit Data Kontak" : "Formulir Kontak" ?></h2>

<form method="post">
    <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">

    <label class="judul">Nama Lengkap</label>
    <input type="text" name="nama" placeholder="Masukkan nama lengkap" required
           value="<?= htmlspecialchars($edit['nama'] ?? '') ?>">

    <label class="judul">Email</label>
    <input type="email" name="email" placeholder="nama@email.com" required
           value="<?= htmlspecialchars($edit['email'] ?? '') ?>">

    <label class="judul">Semester</label>
    <input type="number" name="semester" min="1" max="8" required
           value="<?= $edit['semester'] ?? '' ?>">

    <label class="judul">Tanggal Kunjungan</label>
    <input type="date" name="tanggal" required value="<?= $edit['tanggal'] ?? '' ?>">

    <label class="judul">Jenis Pesan</label>
    <label><input type="radio" name="jenis_pesan" value="pertanyaan"
        <?= ($edit && $edit['jenis_pesan'] == 'pertanyaan') ? 'checked' : '' ?>> Pertanyaan</label>
    <label><input type="radio" name="jenis_pesan" value="saran"
        <?= ($edit && $edit['jenis_pesan'] == 'saran') ? 'checked' : '' ?>> Saran</label>

    <label class="judul">Topik yang Diminati</label>
    <label><input type="checkbox" name="minat[]" value="HTML"
        <?= in_array('HTML', $minatEdit) ? 'checked' : '' ?>> HTML</label>
    <label><input type="checkbox" name="minat[]" value="CSS"
        <?= in_array('CSS', $minatEdit) ? 'checked' : '' ?>> CSS</label>

    <label class="judul">Program Studi</label>
    <select name="prodi" required>
        <option value="">-- Pilih Program Studi --</option>
        <option value="SI" <?= ($edit && $edit['prodi'] == 'SI') ? 'selected' : '' ?>>SI</option>
        <option value="TI" <?= ($edit && $edit['prodi'] == 'TI') ? 'selected' : '' ?>>TI</option>
    </select>

    <label class="judul">Pesan</label>
    <textarea name="pesan" placeholder="Tulis pesan Anda" required><?= htmlspecialchars($edit['pesan'] ?? '') ?></textarea>

    <br>
<button type="submit"><?= $edit ? 'Simpan Perubahan' : 'Kirim' ?></button>    <a class="btn" href="index.php">Batal</a>
</form>

<h2>Data Kontak dari Basis Data</h2>

<div class="kartu-wrap">
<?php while ($row = mysqli_fetch_assoc($data)): ?>
    <div class="kartu">
<div class="aksi-data">
<a class="btn-edit" href="index.php?edit=<?= $row['id'] ?>">Edit</a>
<form method="post" onsubmit="return confirm('Yakin hapus data ini?')">
<input type="hidden" name="aksi" value="hapus">
<input type="hidden" name="id" value="<?= $row['id'] ?>">
<button class="btn-delete" type="submit">Delete</button>
</form>
</div>
<b>ID: <?= $row['id'] ?></b><br>        Nama: <?= htmlspecialchars($row['nama']) ?><br>
        Email: <?= htmlspecialchars($row['email']) ?><br>
        Semester: <?= $row['semester'] ?><br>
        Tanggal Kunjungan: <?= $row['tanggal'] ?><br>
        Jenis Pesan: <?= htmlspecialchars($row['jenis_pesan']) ?><br>
        Topik yang Diminati: <?= htmlspecialchars($row['minat']) ?><br>
        Program Studi: <?= htmlspecialchars($row['prodi']) ?><br><br>
        Pesan: <?= htmlspecialchars($row['pesan']) ?>
    </div>
<?php endwhile; ?>
</div>

</div>
<footer>&copy; 2026 HANNY ARFA [2622500054]</footer>
</body>
</html>