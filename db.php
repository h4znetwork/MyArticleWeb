<?php
$host = "localhost";
$user = "root";
$pass = "123455"; // Masukkan password yang kamu buat pas secure-installation
$db   = "hz4_article"; // Pastikan namanya hz4_article sesuai yang dibuat tadi

$conn = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi (ibarat nge-ping gateway)
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>