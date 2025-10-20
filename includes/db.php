<?php
$host = "localhost"; // sesuaikan jika beda
$user = "root";      // sesuaikan dengan phpMyAdmin
$pass = "";          // password database (kosong jika default XAMPP)
$dbname = "absensi-qr"; // nama database kamu

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>