<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/clear_error.php';


if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

$success = $error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_POST['user_id'];
    $tanggal = $_POST['tanggal'];
    $waktu = $_POST['waktu'];

    $stmt = $conn->prepare("INSERT INTO absensi (user_id, tanggal, waktu) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $user_id, $tanggal, $waktu);

    if ($stmt->execute()) {
        $success = "Absensi berhasil ditambahkan secara manual.";
    } else {
        $error = "Gagal menambahkan absensi.";
    }
}

$users = $conn->query("SELECT id, nama_lengkap FROM users WHERE role = 'mahasiswa' ORDER BY nama_lengkap ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Absensi Manual</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5" style="max-width: 600px;">
    <h4 class="mb-4">📝 Tambah Absensi Manual</h4>

    <div class="d-flex justify-content-between mb-3">
        <a href="dashboard.php" class="btn btn-secondary">← Dashboard</a>
        <a href="logout.php" class="btn btn-danger">🔓 Logout</a>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php elseif ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" class="card p-4 shadow-sm">
        <div class="mb-3">
            <label class="form-label">Pilih Mahasiswa</label>
            <select name="user_id" class="form-select" required>
                <option value="" selected disabled>-- Pilih Mahasiswa --</option>
                <?php while ($mhs = $users->fetch_assoc()): ?>
                    <option value="<?= $mhs['id'] ?>"><?= htmlspecialchars($mhs['nama_lengkap']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d') ?>" required>
        </div>
        <button class="btn btn-primary w-100">💾 Tambahkan Absensi</button>
    </form>
</div>
</body>
</html>