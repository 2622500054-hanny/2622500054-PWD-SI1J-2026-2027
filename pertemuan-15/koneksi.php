<?php
mysqli_report(MYSQLI_REPORT_OFF);
$koneksi = mysqli_connect("localhost", "root", "", "db_pwd_2622500054");
if (!$koneksi) die("Koneksi ke basis data gagal.");
mysqli_set_charset($koneksi, "utf8mb4");