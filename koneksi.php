<?php
$host   = "localhost";
$user   = "root";
$pass   = "";
$dbname = "portofolio_db";

// Membuat koneksi pakai mysqli
$koneksi = new mysqli($host, $user, $pass, $dbname);

// Cek kalau koneksi gagal
if ($koneksi->connect_error) {
    die("Koneksi database gagal: " . $koneksi->connect_error);
}