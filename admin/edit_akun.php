<?php
require_once '../includes/db.php';

if (!isset($_GET['id'])) {
    header("Location: akun.php");
    exit;
}

$id = $_GET['id'];
$query = $conn->prepare("SELECT * FROM users WHERE id = ?");
$query->bind_param("i", $id);
$query->execute();
$result = $query->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    echo "Data tidak ditemukan.";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $qr_code = $_POST['qr_code'];

    $stmt = $conn->prepare("UPDATE users SET nama = ?, username = ?, qr_code = ? WHERE id = ?");
    $stmt->bind_param("sssi", $nama, $username, $qr_code, $id);
    
    if ($stmt->execute()) {
        header("Location: akun.php");
        exit;
    } else {
        echo "Gagal update data.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Akun Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h3>Edit Akun Mahasiswa</h3>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($user['nama']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Username / NIM</label>
            <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">QR Code</label>
            <input type="text" name="qr_code" class="form-control" value="<?= htmlspecialchars($user['qr_code']) ?>" required>
        </div>
        <button class="btn btn-primary">Simpan Perubahan</button>
        <a href="akun.php" class="btn btn-secondary">Batal</a>
    </form>
</div>
</body>
</html>
