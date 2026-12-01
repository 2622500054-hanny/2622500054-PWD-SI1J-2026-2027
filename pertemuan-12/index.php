<?php
session_start();
require "koneksi.php";
require "fungsi.php";

// Ambil flash message dari session (kalau habis redirect)
$pesanError = ambilFlash("error");
$pesanSukses = ambilFlash("sukses");
$dataLama = ambilFlash("old") ?? [];
$dataLama = array_merge([
    "nama" => "", "email" => "", "semester" => "", "tanggal" => "",
    "jenis_pesan" => "", "minat" => [], "prodi" => "", "pesan" => ""
], $dataLama);

// Kalau form dikirim
if (isPost()) {
    $input = bersihkanInput($_POST);
    $dataLama = $input;
    $error = validasiKontak($input);

    if ($error) {
        simpanFlash("error", $error);
        simpanFlash("old", $input);
    } else {
        if (simpanKontak($koneksi, $input)) {
            simpanFlash("sukses", "Data berhasil disimpan ke database.");
            $dataLama = [];
        } else {
            simpanFlash("error", ["Data gagal disimpan ke database."]);
            simpanFlash("old", $input);
        }
    }
    header("Location: index.php#contact");
    exit;
}

$kontak = tampilKontak($koneksi);

// Data Mahasiswa - HANNY ARFA
$nim = "2622500054";
$namaMahasiswa = "HANNY ARFA";
$programStudi = "SI";
$tahunAkademik = "2026/2027";
$semester = 1;
$ipk = 3.75;
$statusAktif = true;
$catatanTambahan = null;
const NAMA_MATA_KULIAH = "Pemrograman Web Dasar";
const PROFIL_GITHUB = "2622500054-hanny";
$batasSemester = 8;
$sisaSemester = $batasSemester - $semester;
$statusSemester = ($semester >= 1 && $semester <= $batasSemester && $statusAktif) ? "Sesuai rentang" : "Perlu diperiksa";
$keteranganSemester = $semester < 3 ? "Semester awal" : ($semester <= 6 ? "Semester menengah" : "Semester akhir");
$namaProdi = $programStudi == "SI" ? "Sistem Informasi" : "Teknik Informatika";
$fokusProgramStudi = $programStudi == "SI" ? "Sistem informasi dan proses bisnis" : "Komputasi dan pengembangan perangkat lunak";
$teknologiWeb = ["HTML", "CSS", "JavaScript", "PHP", "MySQL"];
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Profil Mahasiswa</title>
<link rel="stylesheet" href="style.css" />
</head>
<body>
<header>
<div class="header-top">
<h1>Profil Mahasiswa</h1>
<button class="nav-toggle" id="navToggle" type="button" aria-label="Buka navigasi" aria-controls="navMenu" aria-expanded="false">&#9776;</button>
</div>
<nav><ul id="navMenu">
<li><a href="#home">Beranda</a></li>
<li><a href="#about">Tentang</a></li>
<li><a href="#contact">Kontak</a></li>
</ul></nav>
</header>
<main>
<section id="home">
<h2>Selamat Datang</h2>
<p>Halo, saya <?= tebal($namaMahasiswa); ?>. Saya sedang mempelajari matakuliah <strong><?= bersihkan(NAMA_MATA_KULIAH); ?></strong> pada tahun akademik <?= bersihkan($tahunAkademik); ?>.</p>
<img src="img/foto-profil.jpeg" alt="Foto profil Nama Mahasiswa" />
</section>
<section id="about">
<h2>Tentang Saya</h2>
<article>
<h3>Profil Singkat</h3>
<p>Program Studi: <?= bersihkan("$namaProdi ($programStudi)"); ?></p>
<p>Fokus program studi: <?= bersihkan($fokusProgramStudi); ?></p>
<p>Status mahasiswa: <?= $statusAktif ? "Aktif" : "Tidak aktif"; ?></p>
<p>Semester: <?= bersihkan("$semester ($keteranganSemester)"); ?></p>
<p>Sisa semester hingga batas: <?= bersihkan($sisaSemester); ?></p>
<p>Pemeriksaan rentang semester: <?= bersihkan($statusSemester); ?></p>
<p>IPK: <?= number_format($ipk, 2, ',', '.'); ?></p>
<p>Catatan tambahan: <?= $catatanTambahan === null ? "Belum ada" : bersihkan($catatanTambahan); ?></p>
<h3>Target Belajar (Perulangan for)</h3>
<ol>
<?php for ($i = 1; $i <= 5; $i++) : ?>
<li>Target belajar ke-<?= $i; ?>: <?= ["Memahami sintaks dasar PHP.", "Menggunakan variabel dan konstanta.", "Menerapkan operator dan percabangan.", "Menggunakan perulangan for dan while.", "Belum dipetakan"][$i - 1] ?? "Belum dipetakan"; ?></li>
<?php endfor; ?>
</ol>
<h3>Teknologi Web yang Dipelajari</h3>
<p>Teknologi pertama yang dipelajari: <?= bersihkan($teknologiWeb[0]); ?></p>
<p>Daftar teknologi yang dipelajari:</p>
<ul>
<?php foreach ($teknologiWeb as $t) : ?><li><?= bersihkan($t); ?></li><?php endforeach; ?>
</ul>
<h3>Semester (Perulangan while):</h3>
<ol>
<?php $n = 1; while ($n <= 3) : echo "<li>Semester $n</li>"; $n++; endwhile; ?>
</ol>
</article>
</section>
<section id="contact">
<h2>Kontak</h2>
<p>Kunjungi <a target="_blank" href="https://github.com/<?= bersihkan(PROFIL_GITHUB); ?>">profil GitHub saya</a>.</p>

<?php if ($pesanError) : ?>
<ul class="form-feedback-error"><?php foreach ($pesanError as $e) : ?><li><?= bersihkan($e); ?></li><?php endforeach; ?></ul>
<?php elseif ($pesanSukses) : ?>
<p class="form-feedback-success"><?= bersihkan($pesanSukses); ?></p>
<?php endif; ?>

<form id="contactForm" class="js-contact-form" data-validation="contact" action="index.php" method="post" novalidate>
<p class="form-feedback" data-form-feedback aria-live="polite"></p>
<div class="form-group">
<label for="nama">Nama Lengkap</label><br />
<input class="input-form" type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap" minlength="3" maxlength="50" required value="<?= bersihkan($dataLama["nama"]); ?>" />
</div>
<div class="form-group">
<label for="email">Email</label><br />
<input class="input-form" type="email" id="email" name="email" placeholder="nama@email.com" required value="<?= bersihkan($dataLama["email"]); ?>" />
</div>
<div class="form-group">
<label for="semester">Semester</label><br />
<input class="input-form" type="number" id="semester" name="semester" min="1" max="14" required value="<?= bersihkan($dataLama["semester"]); ?>" />
</div>
<div class="form-group">
<label for="tanggal">Tanggal Kunjungan</label><br />
<input class="input-form" type="date" id="tanggal" name="tanggal" required value="<?= bersihkan($dataLama["tanggal"]); ?>" />
</div>
<div class="form-group">
<p>Jenis Pesan</p>
<input type="radio" id="pertanyaan" name="jenis_pesan" value="pertanyaan" required <?= $dataLama["jenis_pesan"] === "pertanyaan" ? "checked" : "" ?> /><label for="pertanyaan">Pertanyaan</label>
<input type="radio" id="saran" name="jenis_pesan" value="saran" <?= $dataLama["jenis_pesan"] === "saran" ? "checked" : "" ?> /><label for="saran">Saran</label>
</div>
<div class="form-group">
<p>Topik yang Diminati</p>
<input type="checkbox" id="minat-html" name="minat[]" value="HTML" <?= in_array("HTML", $dataLama["minat"], true) ? "checked" : "" ?> /><label for="minat-html">HTML</label>
<input type="checkbox" id="minat-css" name="minat[]" value="CSS" <?= in_array("CSS", $dataLama["minat"], true) ? "checked" : "" ?> /><label for="minat-css">CSS</label>
</div>
<div class="form-group">
<label for="prodi">Program Studi</label><br />
<select class="input-form" id="prodi" name="prodi" required>
<option value="">-- Pilih Program Studi --</option>
<option value="SI" <?= $dataLama["prodi"] === "SI" ? "selected" : "" ?>>Sistem Informasi</option>
<option value="TI" <?= $dataLama["prodi"] === "TI" ? "selected" : "" ?>>Teknik Informatika</option>
</select>
</div>
<div class="form-group">
<label for="pesan">Pesan</label><br />
<textarea class="input-form" id="pesan" name="pesan" maxlength="300" placeholder="Tulis pesan Anda" required><?= bersihkan($dataLama["pesan"]); ?></textarea>
</div>
<button type="submit">Kirim</button>
<button type="reset">Batal</button>
</form>

<article id="hasilKontak" class="submission-result" aria-live="polite">
<h3>Data Kontak dari Basis Data</h3>
<?php if (count($kontak) > 0) : ?>
<?php foreach ($kontak as $d) : ?>
<section>
<p><strong>ID:</strong> <?= bersihkan($d["id"]); ?></p>
<p><strong>Nama:</strong> <?= bersihkan($d["nama"]); ?></p>
<p><strong>Email:</strong> <?= bersihkan($d["email"]); ?></p>
<p><strong>Semester:</strong> <?= bersihkan($d["semester"]); ?></p>
<p><strong>Tanggal Kunjungan:</strong> <?= bersihkan($d["tanggal"]); ?></p>
<p><strong>Jenis Pesan:</strong> <?= bersihkan($d["jenis_pesan"]); ?></p>
<p><strong>Topik yang Diminati:</strong> <?= bersihkan($d["minat"]); ?></p>
<p><strong>Program Studi:</strong> <?= bersihkan($d["prodi"]); ?></p>
<p><strong>Pesan:</strong> <?= nl2br(bersihkan($d["pesan"])); ?></p>
</section>
<?php endforeach; ?>
<?php else : ?>
<p>Belum ada data kontak yang tersimpan.</p>
<?php endif; ?>
</article>
</section>
</main>
<footer>
<p>&copy; <?= date("Y"); ?> <?= bersihkan($namaMahasiswa); ?> [<?= bersihkan($nim); ?>]</p>
</footer>
<script src="script.js"></script>
</body>
</html>