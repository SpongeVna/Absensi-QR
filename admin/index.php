<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';

// Ambil nama admin dari session
$nama = $_SESSION['nama'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom px-4">
    <div class="container-fluid">
        <span class="navbar-brand fw-bold">Absensi QR - Admin</span>
        <div class="d-flex">
            <span class="text-white me-3"><?= $nama ?></span>
            <a href="../logout.php" class="btn btn-light btn-danger">Logout</a>
        </div>
    </div>
</nav>

<!-- Konten -->
<div class="container my-5">
    <h3 class="mb-4">👋 Selamat Datang, <?= $nama ?>!</h3>

    <div class="row g-4">
        <div class="col-md-6 col-xl-4">
            <div class="card p-4 shadow-sm">
                <h5>📊 Rekap Kehadiran</h5>
                <p>Lihat data kehadiran semua mahasiswa.</p>
                <a href="rekap.php" class="btn btn-outline-primary w-100">Lihat Rekap</a>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="card p-4 shadow-sm">
                <h5>🧑‍🎓 Manajemen Mahasiswa</h5>
                <p>Edit, hapus, atau tambahkan akun mahasiswa.</p>
                <a href="akun.php" class="btn btn-outline-primary w-100">Kelola Akun</a>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="card p-4 shadow-sm">
                <h5>📷 Scan QR Mahasiswa</h5>
                <p>Scan barcode mahasiswa secara langsung.</p>
                <a href="scan.php" class="btn btn-outline-primary w-100">Buka Scanner</a>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="card p-4 shadow-sm">
                <h5>📝 Absensi Manual</h5>
                <p>Isi atau ubah data absen secara manual.</p>
                <a href="absen-manual.php" class="btn btn-outline-primary w-100">Absen Manual</a>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="card p-4 shadow-sm">
                <h5>📩 Izin Mahasiswa</h5>
                <p>Lihat dan verifikasi permohonan izin.</p>
                <a href="izin-list.php" class="btn btn-outline-primary w-100">Lihat Izin</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>