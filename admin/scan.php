<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['qrcode'])) {
    $scanValue = $_POST['qrcode'];

    if (strpos($scanValue, '|') !== false) {
        list($qr_code, $tanggal_qr) = explode('|', $scanValue);
        $tanggal = date('Y-m-d');
        $waktu   = date('H:i:s');
        $status  = 'Hadir';

        if ($tanggal_qr === $tanggal) {
            $stmt = $conn->prepare("SELECT id FROM users WHERE qr_code = ? AND role = 'mahasiswa'");
            $stmt->bind_param("s", $qr_code);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                $stmt->bind_result($user_id);
                $stmt->fetch();

                // Cek apakah sudah absen hari ini
                $cek = $conn->prepare("SELECT id FROM absensi WHERE user_id = ? AND tanggal = ?");
                $cek->bind_param("is", $user_id, $tanggal);
                $cek->execute();
                $cek->store_result();

                if ($cek->num_rows === 0) {
                    $insert = $conn->prepare("INSERT INTO absensi (user_id, tanggal, waktu, status) VALUES (?, ?, ?, ?)");
                    $insert->bind_param("isss", $user_id, $tanggal, $waktu, $status);
                    if ($insert->execute()) {
                        $success = "✅ Absensi berhasil dicatat.";
                    } else {
                        $error = "❌ Gagal menyimpan absensi.";
                    }
                } else {
                    $error = "⚠️ Mahasiswa sudah absen hari ini.";
                }
            } else {
                $error = "❌ QR Code tidak dikenali.";
            }
        } else {
            $error = "⚠️ QR Code ini hanya berlaku untuk tanggal $tanggal_qr.";
        }
    } else {
        $error = "❌ Format QR tidak valid.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Scan QR Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
</head>
<body class="bg-light">
<div class="container py-5">
    <h3 class="mb-4">📷 Scan QR Mahasiswa</h3>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php elseif ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <!-- Scanner QR -->
    <div class="card shadow-sm p-4 mb-4">
        <div id="reader" style="width: 100%; max-width: 500px; margin: auto;"></div>
        <form method="POST" id="scan-form" class="d-none">
            <input type="hidden" name="qrcode" id="qrcode-input">
        </form>
    </div>

    <a href="index.php" class="btn btn-secondary w-100 mt-4">⬅️ Kembali ke Dashboard</a>
</div>

<script>
function onScanSuccess(decodedText, decodedResult) {
    document.getElementById("qrcode-input").value = decodedText;
    document.getElementById("scan-form").submit();
    html5QrcodeScanner.clear(); // Stop scanning
}

const html5QrcodeScanner = new Html5QrcodeScanner(
    "reader", {
        fps: 10,
        qrbox: 250
    }, false
);

html5QrcodeScanner.render(onScanSuccess);
</script>
</body>
</html>