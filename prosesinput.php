<?php
require "koneksi.php";

$nama   = $_POST["nama"];
$email  = $_POST["email"];
$subjek = $_POST["subjek"];
$pesan  = $_POST["pesan"];

if (empty($nama) || empty($email) || empty($subjek) || empty($pesan)) {
    echo "<script>alert('Semua kolom wajib diisi!'); window.location.href='index.html';</script>";
    exit;
}

$query = $koneksi->prepare("INSERT INTO pesan_kontak (nama, email, subjek, pesan) VALUES (?, ?, ?, ?)");

$query->bind_param("ssss", $nama, $email, $subjek, $pesan);
$hasil = $query->execute();

if ($hasil) {
    echo "<script>alert('Pesan Sudah Terkirim :)'); window.location.href='index.html';</script>";
} else {
    echo "<script>alert('Gagal Terkirim :('); window.location.href='index.html';</script>";
}
?>