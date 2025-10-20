<?php
require_once '../includes/auth.php';
require_once '../includes/phpqrcode/qrlib.php';
require_once '../includes/db.php';

$user_id = $_SESSION['user_id'];
$query = mysqli_query($conn, "SELECT nama, qr_code FROM users WHERE id = '$user_id'");
$data = mysqli_fetch_assoc($query);

$nama = $data['nama'];
$qr_code_base = $data['qr_code'];

// QR Code Harian
$tanggal_hari_ini = date('Y-m-d');
$qr_code_value = $qr_code_base . '|' . $tanggal_hari_ini;

// File QR disimpan dengan nama: [username]-[YYYYMMDD].png
$filename = '../assets/qrcodes/' . $qr_code_base . '-' . date('Ymd') . '.png';

if (!file_exists('../assets/qrcodes/')) {
    mkdir('../assets/qrcodes/', 0777, true);
}

// Generate QR jika belum ada
if (!file_exists($filename)) {
    QRcode::png($qr_code_value, $filename, QR_ECLEVEL_H, 6, 4);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>QR Code Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5 text-center">
    <h3 class="mb-3">Halo, <?= $nama; ?></h3>
    <p>Berikut adalah QR Code untuk kehadiran hari ini (<?= date('d M Y'); ?>)</p>
    <img src="<?= $filename ?>" alt="QR Code <?= $nama ?>" class="img-thumbnail" width="300">
    <p class="mt-3 text-muted">Kode: <strong><?= $qr_code_value ?></strong></p>
<a href="index.php" class="btn btn-secondary w-100 mt-4">⬅️ Kembali ke Dashboard</a>
</div>
</body>
</html>