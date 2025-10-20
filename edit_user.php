<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/clear_error.php';


if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'] ?? 0;
$success = $error = "";

// Ambil data user
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    die("User tidak ditemukan.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (!empty($password)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $update = $conn->prepare("UPDATE users SET nama_lengkap = ?, username = ?, password = ? WHERE id = ?");
        $update->bind_param("sssi", $nama, $username, $hash, $id);
    } else {
        $update = $conn->prepare("UPDATE users SET nama_lengkap = ?, username = ? WHERE id = ?");
        $update->bind_param("ssi", $nama, $username, $id);
    }

    if ($update->execute()) {
        $success = "Data mahasiswa berhasil diperbarui.";
    } else {
        $error = "Gagal memperbarui data.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5" style="max-width: 600px;">
    <h4 class="mb-4">✏️ Edit Mahasiswa</h4>

    <div class="mb-3 d-flex justify-content-between">
        <a href="kelola_user.php" class="btn btn-secondary">← Kembali</a>
        <a href="logout.php" class="btn btn-danger">🔓 Logout</a>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php elseif ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" class="card p-4 shadow-sm">
        <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($data['nama_lengkap']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($data['username']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password Baru (Opsional)</label>
            <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak diubah">
        </div>
        <button class="btn btn-primary w-100">💾 Simpan Perubahan</button>
    </form>
</div>
</body>
</html>