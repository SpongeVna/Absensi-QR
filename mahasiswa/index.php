<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';

// Cek apakah user role-nya mahasiswa
if ($_SESSION['role'] !== 'mahasiswa') {
    header("Location: ../logout.php");
    exit;
}

$nama = $_SESSION['nama'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom px-4">
    <div class="container-fluid">
        <span class="navbar-brand fw-bold">Absensi QR - Mahasiswa</span>
        <div class="d-flex">
            <span class="text-white me-3">👋 <?= $nama ?></span>
            <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>

<!-- Konten -->
<div class="container py-5">
    <h3 class="mb-4">Selamat datang, <?= $nama ?>!</h3>
    <div class="row g-4">

        <div class="col-md-6 col-xl-4">
            <div class="card shadow-sm p-4">
                <h5>📷 Scan QR</h5>
                <p>Lakukan absensi harian dengan memindai QR Code Anda.</p>
                <a href="scan.php" class="btn btn-outline-primary w-100">Scan Sekarang</a>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="card shadow-sm p-4">
                <h5>📅 Riwayat Absensi</h5>
                <p>Lihat data kehadiran Anda secara lengkap.</p>
                <a href="riwayat.php" class="btn btn-outline-primary w-100">Lihat Riwayat</a>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="card shadow-sm p-4">
                <h5>🔐 Ganti Password</h5>
                <p>Update password akun Anda demi keamanan.</p>
                <a href="ganti-password.php" class="btn btn-outline-warning w-100">Ganti Password</a>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="card shadow-sm p-4">
                <h5>📝 Ajukan Izin</h5>
                <p>Upload bukti izin jika tidak bisa hadir kuliah.</p>
                <a href="izin.php" class="btn btn-outline-success w-100">Ajukan Izin</a>
            </div>
        </div>

    </div>
</div>
</body>
</html>