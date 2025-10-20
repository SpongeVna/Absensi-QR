<?php
require_once 'includes/phpqrcode/qrlib.php';
require_once 'includes/db.php';

// Pastikan folder qrcodes/ sudah ada
$outputDir = 'qrcodes/';
if (!file_exists($outputDir)) {
    mkdir($outputDir, 0777, true);
}

// Ambil semua mahasiswa dari tabel users
$query = "SELECT username, qr_code FROM users WHERE role = 'mahasiswa'";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query Error: " . mysqli_error($conn));
}

while ($row = mysqli_fetch_assoc($result)) {
    $username = $row['username'];
    $qrCodeValue = $row['qr_code'];

    // Nama file QR
    $filePath = $outputDir . $username . '.png';

    // Generate QR Code
    QRcode::png($qrCodeValue, $filePath, QR_ECLEVEL_H, 6, 4);
    echo "QR Code untuk {$username} berhasil dibuat di {$filePath} <br>";
}

echo "<br><strong>✅ Semua QR Code berhasil digenerate!</strong>";
?>