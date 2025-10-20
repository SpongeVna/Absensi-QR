<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/clear_error.php';


if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'mahasiswa') {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$success = $error = "";

// Ambil data lama
$query = $conn->prepare("SELECT * FROM users WHERE id = ?");
$query->bind_param("i", $user_id);
$query->execute();
$user = $query->get_result()->fetch_assoc();

// Proses update data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $password = $_POST['password'];

    if (!empty($password)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET nama_lengkap = ?, password = ? WHERE id = ?");
        $stmt->bind_param("ssi", $nama, $hash, $user_id);
    } else {
        $stmt = $conn->prepare("UPDATE users SET nama_lengkap = ? WHERE id = ?");
        $stmt->bind_param("si", $nama, $user_id);
    }

    if ($stmt->execute()) {
        $_SESSION['nama'] = $nama;
        $success = "Profil berhasil diperbarui.";
    } else {
        $error = "Gagal memperbarui data.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Profil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5" style="max-width: 600px;">
    <h4 class="mb-4">✏️ Edit Profil Mahasiswa</h4>

    <div class="d-flex justify-content-between mb-3">
        <a href="scan.php" class="btn btn-secondary">← Kembali</a>
        <a href="logout.php" class="btn btn-danger">🔓 Logout</a>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php elseif ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" class="card p-4 shadow-sm">
        <div class="mb-3">
            <label for="nama" class="form-label">Nama Lengkap</label>
            <input type="text" name="nama" class="form-control" id="nama"
                   value="<?= htmlspecialchars($user['nama_lengkap']) ?>" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password Baru (opsional)</label>
            <input type="password" name="password" class="form-control" id="password"
                   placeholder="Kosongkan jika tidak ingin diganti">
        </div>
        <button class="btn btn-primary w-100">💾 Simpan Perubahan</button>
    </form>
</div>
</body>
</html>