<?php
function bersihkan($teks) {
    return htmlspecialchars($teks ?? "", ENT_QUOTES, "UTF-8");
}
function tebal($teks) {
    return "<strong>" . bersihkan($teks) . "</strong>";
}
function isPost() {
    return $_SERVER["REQUEST_METHOD"] === "POST";
}
function simpanFlash($key, $val) {
    $_SESSION["flash_" . $key] = $val;
}
function ambilFlash($key) {
    $k = "flash_" . $key;
    $v = $_SESSION[$k] ?? null;
    unset($_SESSION[$k]);
    return $v;
}
function bersihkanInput($post) {
    $teks = fn($k) => isset($post[$k]) && is_string($post[$k]) ? trim($post[$k]) : "";
    $minat = [];
    if (isset($post["minat"]) && is_array($post["minat"])) {
        foreach ($post["minat"] as $m) {
            if ($m === "HTML" || $m === "CSS") $minat[] = $m;
        }
    }
    return [
        "nama" => $teks("nama"),
        "email" => $teks("email"),
        "semester" => $teks("semester"),
        "tanggal" => $teks("tanggal"),
        "jenis_pesan" => $teks("jenis_pesan"),
        "minat" => $minat,
        "prodi" => $teks("prodi"),
        "pesan" => $teks("pesan"),
    ];
}
function validasiKontak($d) {
    $e = [];
    if (strlen($d["nama"]) < 3 || strlen($d["nama"]) > 50) $e[] = "Nama harus diisi 3 sampai 50 karakter.";
    if (!filter_var($d["email"], FILTER_VALIDATE_EMAIL)) $e[] = "Alamat email tidak valid.";
    $s = filter_var($d["semester"], FILTER_VALIDATE_INT);
    if ($s === false || $s < 1 || $s > 14) $e[] = "Semester harus berupa angka 1 sampai 14.";
    $tglOk = false;
    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $d["tanggal"])) {
        [$y, $m, $day] = explode("-", $d["tanggal"]);
        $tglOk = checkdate((int)$m, (int)$day, (int)$y);
    }
    if (!$tglOk) $e[] = "Tanggal kunjungan tidak valid.";
    if (!in_array($d["jenis_pesan"], ["pertanyaan", "saran"], true)) $e[] = "Jenis pesan tidak valid.";
    if (empty($d["minat"])) $e[] = "Pilih minimal satu topik yang diminati.";
    if (!in_array($d["prodi"], ["SI", "TI"], true)) $e[] = "Program studi tidak valid.";
    if ($d["pesan"] === "" || strlen($d["pesan"]) > 300) $e[] = "Pesan harus diisi dan maksimal 300 karakter.";
    return $e;
}
function simpanKontak($koneksi, $d) {
    $sql = "INSERT INTO tbl_kontak_2622500054 (nama, email, semester, tanggal, jenis_pesan, minat, prodi, pesan) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($koneksi, $sql);
    if (!$stmt) return false;
    $semesterInt = (int)$d["semester"];
    $minatStr = implode(", ", $d["minat"]);
    mysqli_stmt_bind_param($stmt, "ssisssss", $d["nama"], $d["email"], $semesterInt, $d["tanggal"], $d["jenis_pesan"], $minatStr, $d["prodi"], $d["pesan"]);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}
function tampilKontak($koneksi) {
    $q = mysqli_query($koneksi, "SELECT * FROM tbl_kontak_2622500054");
    if (!$q) die("Kueri SELECT gagal dijalankan.");
    $out = [];
    while ($r = mysqli_fetch_assoc($q)) $out[] = $r;
    return $out;
}