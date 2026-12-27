<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();
require "koneksi.php";
require "fungsi.php";

// ===== P14: Flash dari session =====
$errors = $_SESSION["form_errors"] ?? [];
$statusValidasi = $_SESSION["status_validasi"] ?? "";
$oldInput = $_SESSION["old_input"] ?? [];
$hasOldInput = !empty($oldInput);
$blokirForm = $_SESSION["blokir_form"] ?? false;
unset($_SESSION["form_errors"], $_SESSION["status_validasi"], $_SESSION["old_input"], $_SESSION["blokir_form"]);

$dataLama = ["nama"=>"","email"=>"","semester"=>"","tanggal"=>"","jenis_pesan"=>"","minat"=>[],"prodi"=>"","pesan"=>""];

// ===== P14: Proses POST =====
$aksiForm = "";
$idUpdate = null;
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $aksiForm = is_string($_POST["aksi"] ?? null) ? $_POST["aksi"] : "";

    // P15: menambahkan aksi hapus
    if (!in_array($aksiForm, ["tambah", "update", "hapus"], true)) {
        $_SESSION["form_errors"] = ["Aksi formulir tidak valid. Tidak ada perubahan data yang dilakukan."];
        $_SESSION["blokir_form"] = true;
        header("Location: index.php#contact");
        exit;
    }

    // P15: Memvalidasi primary key sebelum proses DELETE.
    if ($aksiForm === "hapus") {
        $idInput = is_string($_POST["id"] ?? null) ? trim($_POST["id"]) : "";
        $idHapus = filter_var($idInput, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
        if ($idHapus === false) {
            $_SESSION["form_errors"] = ["ID data tidak valid. Penghapusan tidak dapat dilakukan."];
            unset($_SESSION["status_validasi"], $_SESSION["old_input"]);
        } else {
            $sqlDelete = "DELETE FROM tbl_kontak_2622500054 WHERE id = ?";
            $stmtDelete = mysqli_prepare($koneksi, $sqlDelete);
            if (!$stmtDelete) {
                $_SESSION["form_errors"] = ["Kueri DELETE gagal disiapkan."];
                unset($_SESSION["status_validasi"], $_SESSION["old_input"]);
            } else {
                mysqli_stmt_bind_param($stmtDelete, "i", $idHapus);
                if (mysqli_stmt_execute($stmtDelete)) {
                    if (mysqli_stmt_affected_rows($stmtDelete) === 1) {
                        $_SESSION["status_validasi"] = "Data berhasil dihapus.";
                        unset($_SESSION["form_errors"], $_SESSION["old_input"]);
                    } else {
                        $_SESSION["form_errors"] = ["Data tidak ditemukan atau tidak ada data yang dihapus."];
                        unset($_SESSION["status_validasi"], $_SESSION["old_input"]);
                    }
                } else {
                    $_SESSION["form_errors"] = ["Penghapusan data gagal dijalankan."];
                    unset($_SESSION["status_validasi"], $_SESSION["old_input"]);
                }
                mysqli_stmt_close($stmtDelete);
            }
        }
        header("Location: index.php#contact");
        exit;
    }

    if ($aksiForm === "update") {
        $idInput = is_string($_POST["id"] ?? null) ? trim($_POST["id"]) : "";
        $idUpdate = filter_var($idInput, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
        if ($idUpdate === false) {
            $_SESSION["form_errors"] = ["ID data tidak valid. Perubahan tidak dapat disimpan."];
            $_SESSION["old_input"] = [];
            $_SESSION["blokir_form"] = true;
            header("Location: index.php#contact");
            exit;
        }
    }

    $data = bersihkanInput($_POST);
    $oldInput = $data;
    $errors = validasiKontak($data);

    if (count($errors) > 0) {
        $_SESSION["form_errors"] = $errors;
        $_SESSION["old_input"] = $oldInput;
        $tujuan = ($aksiForm === "update") ? "index.php?id=" . $idUpdate . "#contact" : "index.php#contact";
        header("Location: " . $tujuan);
        exit;
    } elseif ($aksiForm === "update") {
        $stmtCek = mysqli_prepare($koneksi, "SELECT id FROM tbl_kontak_2622500054 WHERE id = ?");
        $recordAda = false;
        if ($stmtCek) {
            mysqli_stmt_bind_param($stmtCek, "i", $idUpdate);
            if (mysqli_stmt_execute($stmtCek)) {
                $hasilCek = mysqli_stmt_get_result($stmtCek);
                $recordAda = $hasilCek && mysqli_num_rows($hasilCek) === 1;
                if ($hasilCek) mysqli_free_result($hasilCek);
            }
            mysqli_stmt_close($stmtCek);
        }

        if (!$recordAda) {
            $_SESSION["form_errors"] = ["Data yang akan diubah tidak ditemukan atau tidak dapat diperiksa."];
            $_SESSION["old_input"] = $oldInput;
        } else {
            $sqlUpdate = "UPDATE tbl_kontak_2622500054 SET nama = ?, email = ?, semester = ?, tanggal = ?, jenis_pesan = ?, minat = ?, prodi = ?, pesan = ? WHERE id = ?";
            $stmtUpdate = mysqli_prepare($koneksi, $sqlUpdate);
            if ($stmtUpdate) {
                $minatStr = implode(", ", $data["minat"]);
                $semesterInt = (int)$data["semester"];
                mysqli_stmt_bind_param($stmtUpdate, "ssisssssi", $data["nama"], $data["email"], $semesterInt, $data["tanggal"], $data["jenis_pesan"], $minatStr, $data["prodi"], $data["pesan"], $idUpdate);
                if (mysqli_stmt_execute($stmtUpdate)) {
                    $_SESSION["status_validasi"] = "Perubahan berhasil disimpan.";
                } else {
                    $_SESSION["form_errors"] = ["Perubahan gagal disimpan."];
                    $_SESSION["old_input"] = $oldInput;
                }
                mysqli_stmt_close($stmtUpdate);
            } else {
                $_SESSION["form_errors"] = ["Kueri UPDATE gagal disiapkan."];
                $_SESSION["old_input"] = $oldInput;
            }
        }
    } else {
        if (simpanKontak($koneksi, $data)) {
            $_SESSION["status_validasi"] = "Pesan berhasil disimpan!";
        } else {
            $_SESSION["form_errors"] = ["Gagal menyimpan pesan!"];
            $_SESSION["old_input"] = $oldInput;
        }
    }

    $updateGagal = ($aksiForm === "update" && count($_SESSION["form_errors"] ?? []) > 0);
    $tujuan = $updateGagal ? "index.php?id=" . $idUpdate . "#contact" : "index.php#contact";
    header("Location: " . $tujuan);
    exit;
}

// ===== P13: Ambil 1 data untuk edit =====
$pesanEdit = "";
$dataEdit = null;
if (isset($_GET["id"])) {
    $idInput = is_string($_GET["id"]) ? trim($_GET["id"]) : "";
    $idValid = filter_var($idInput, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
    if ($idValid === false) {
        $pesanEdit = "ID data tidak valid.";
    } else {
        $stmtEdit = mysqli_prepare($koneksi, "SELECT * FROM tbl_kontak_2622500054 WHERE id = ?");
        if ($stmtEdit) {
            mysqli_stmt_bind_param($stmtEdit, "i", $idValid);
            if (mysqli_stmt_execute($stmtEdit)) {
                $hasilEdit = mysqli_stmt_get_result($stmtEdit);
                $dataEdit = $hasilEdit ? mysqli_fetch_assoc($hasilEdit) : null;
                $pesanEdit = $dataEdit ? "Data berhasil ditemukan." : "Data dengan ID tersebut tidak ditemukan.";
                if ($hasilEdit) mysqli_free_result($hasilEdit);
            }
            mysqli_stmt_close($stmtEdit);
        }
    }
}

$modeEdit = isset($_GET["id"]);
$recordDitemukan = ($dataEdit !== null);
if ($hasOldInput) {
    $nilaiForm = array_merge($dataLama, $oldInput);
} elseif ($recordDitemukan) {
    $nilaiForm = $dataEdit;
} else {
    $nilaiForm = $dataLama;
}
if (isset($nilaiForm["minat"]) && is_string($nilaiForm["minat"])) {
    $nilaiForm["minat"] = $nilaiForm["minat"] === "" ? [] : array_map('trim', explode(",", $nilaiForm["minat"]));
}
if (!isset($nilaiForm["minat"]) || !is_array($nilaiForm["minat"])) $nilaiForm["minat"] = [];

$listKontak = tampilKontak($koneksi);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pertemuan 15 - Form Kontak</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Form Kontak</h1>

    <?php if (count($errors) > 0): ?>
        <ul style="color:red; background:#ffe0e0; padding:10px;">
            <?php foreach ($errors as $error): ?><li><?= bersihkan($error); ?></li><?php endforeach; ?>
        </ul>
    <?php elseif ($statusValidasi !== ""): ?>
        <p style="color:green; background:#d9ffd9; padding:10px;"><?= bersihkan($statusValidasi); ?></p>
    <?php endif; ?>

    <?php if (isset($_GET["id"])): ?>
        <p style="background:#fff3cd; padding:10px;"><?= bersihkan($pesanEdit); ?></p>
    <?php endif; ?>

    <?php if (!$blokirForm): ?>
    <form id="contact" method="POST" action="index.php">
        <?php if ($modeEdit && $recordDitemukan): ?>
            <input type="hidden" name="aksi" value="update">
            <input type="hidden" name="id" value="<?= bersihkan($dataEdit["id"]); ?>">
        <?php elseif (!$modeEdit): ?>
            <input type="hidden" name="aksi" value="tambah">
        <?php endif; ?>
        <p><label>Nama:</label><br><input type="text" name="nama" value="<?= htmlspecialchars($nilaiForm['nama'] ?? '') ?>" required></p>
        <p><label>Email:</label><br><input type="email" name="email" value="<?= htmlspecialchars($nilaiForm['email'] ?? '') ?>" required></p>
        <p><label>Semester:</label><br><input type="number" name="semester" min="1" max="14" value="<?= htmlspecialchars($nilaiForm['semester'] ?? '') ?>" required></p>
        <p><label>Tanggal Kunjungan:</label><br><input type="date" name="tanggal" value="<?= htmlspecialchars($nilaiForm['tanggal'] ?? '') ?>" required></p>
        <p><label>Jenis Pesan:</label><br>
            <label><input type="radio" name="jenis_pesan" value="saran" <?= ($nilaiForm['jenis_pesan'] ?? '') == 'saran' ? 'checked' : '' ?>> Saran</label>
            <label><input type="radio" name="jenis_pesan" value="pertanyaan" <?= ($nilaiForm['jenis_pesan'] ?? '') == 'pertanyaan' ? 'checked' : '' ?>> Pertanyaan</label>
        </p>
        <p><label>Minat:</label><br>
            <label><input type="checkbox" name="minat[]" value="HTML" <?= in_array('HTML', $nilaiForm['minat']) ? 'checked' : '' ?>> HTML</label>
            <label><input type="checkbox" name="minat[]" value="CSS" <?= in_array('CSS', $nilaiForm['minat']) ? 'checked' : '' ?>> CSS</label>
        </p>
        <p><label>Program Studi:</label><br>
            <select name="prodi" required>
                <option value="">-- Pilih --</option>
                <option value="SI" <?= ($nilaiForm['prodi'] ?? '') == 'SI' ? 'selected' : '' ?>>SI</option>
                <option value="TI" <?= ($nilaiForm['prodi'] ?? '') == 'TI' ? 'selected' : '' ?>>TI</option>
            </select>
        </p>
        <p><label>Pesan:</label><br><textarea name="pesan" required><?= htmlspecialchars($nilaiForm['pesan'] ?? '') ?></textarea></p>
        <?php if ($modeEdit && $recordDitemukan): ?>
            <button type="submit">Simpan Perubahan</button> <a href="index.php#contact">Batal</a>
        <?php elseif (!$modeEdit): ?>
            <button type="submit">Kirim</button> <button type="reset">Batal</button>
        <?php endif; ?>
    </form>
    <?php endif; ?>

    <hr>
    <h2>Daftar Kontak</h2>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr><th>ID</th><th>Nama</th><th>Email</th><th>Semester</th><th>Tanggal</th><th>Jenis Pesan</th><th>Minat</th><th>Prodi</th><th>Pesan</th><th>Aksi</th></tr>
        <?php if (!empty($listKontak)): ?>
            <?php foreach ($listKontak as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['id']) ?></td>
                <td><?= htmlspecialchars($row['nama']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['semester'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['tanggal'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['jenis_pesan']) ?></td>
                <td><?= htmlspecialchars($row['minat'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['prodi'] ?? '') ?></td>
                <td><?= htmlspecialchars($row['pesan']) ?></td>
                <td>
                    <div class="aksi-data">
                        <a class="btn-edit" href="index.php?id=<?= bersihkan($row["id"]); ?>#contact">Edit</a>
                        <form action="index.php" method="post" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                            <input type="hidden" name="aksi" value="hapus">
                            <input type="hidden" name="id" value="<?= bersihkan($row["id"]); ?>">
                            <button class="btn-delete" type="submit">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="10">Belum ada data</td></tr>
        <?php endif; ?>
    </table>
</body>
</html>