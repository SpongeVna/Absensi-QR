<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

// Handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tanggal = $_POST['tanggal'];
    $alasan = $_POST['alasan'];
    $status = 'menunggu';

    // Upload file
    $target_dir = "../uploads/izin/";
    $file_bukti = $_FILES["file_bukti"]["name"];
    $target_file = $target_dir . basename($file_bukti);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Validasi gambar
    $check = getimagesize($_FILES["file_bukti"]["tmp_name"]);
    if ($check === false) {
        $error = "❌ File yang diupload bukan gambar!";
        $uploadOk = 0;
    }

    // Validasi ukuran file
    if ($_FILES["file_bukti"]["size"] > 2 * 1024 * 1024) {
        $error = "❌ Ukuran file maksimal 2MB!";
        $uploadOk = 0;
    }

    // Validasi format
    $allowed = ['jpg', 'jpeg', 'png'];
    if (!in_array($imageFileType, $allowed)) {
        $error = "❌ Format harus JPG, JPEG, atau PNG!";
        $uploadOk = 0;
    }

    // Simpan file dan data ke DB
    if ($uploadOk && move_uploaded_file($_FILES["file_bukti"]["tmp_name"], $target_file)) {
        $stmt = $conn->prepare("INSERT INTO izin_mahasiswa (user_id, tanggal, alasan, file_bukti, status) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("issss", $user_id, $tanggal, $alasan, $file_bukti, $status);
        if ($stmt->execute()) {
            $success = "✅ Pengajuan izin berhasil dikirim.";
        } else {
            $error = "❌ Gagal menyimpan data izin.";
        }
    } elseif (!$error) {
        $error = "❌ Gagal upload bukti izin.";
    }
}

// Ambil data izin milik user saat ini
$izin = $conn->query("SELECT * FROM izin_mahasiswa WHERE user_id = $user_id ORDER BY tanggal DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengajuan Izin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .container { max-width: 800px; padding-top: 40px; }
    </style>
</head>
<body class="bg-light">
<div class="container">
    <h4 class="mb-4">📩 Pengajuan Izin Mahasiswa</h4>

    <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="card p-4 shadow-sm mb-4">
        <div class="mb-3">
            <label class="form-label">Tanggal Izin</label>
            <input type="date" name="tanggal" class="form-control" required value="<?= date('Y-m-d') ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Alasan Izin</label>
            <textarea name="alasan" class="form-control" rows="3" required></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Upload Bukti (jpg/png, maks 2MB)</label>
            <input type="file" name="file_bukti" class="form-control" accept=".jpg,.jpeg,.png" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Kirim Izin</button>
    </form>

    <div class="card p-3 shadow-sm">
        <h6>📋 Riwayat Izin Saya</h6>
        <div class="table-responsive">
            <table class="table table-bordered mt-3">
                <thead class="table-light">
                    <tr>
                        <th>Tanggal</th>
                        <th>Alasan</th>
                        <th>Bukti</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($izin->num_rows > 0): ?>
                        <?php while ($row = $izin->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['tanggal'] ?></td>
                                <td><?= htmlspecialchars($row['alasan']) ?></td>
                                <td>
                                    <?php if ($row['file_bukti']): ?>
                                        <a href="../uploads/izin/<?= $row['file_bukti'] ?>" target="_blank">📎 Lihat</a>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php
                                        $badge = match ($row['status']) {
                                            'diterima' => 'success',
                                            'ditolak' => 'danger',
                                            default => 'secondary'
                                        };
                                    ?>
                                    <span class="badge bg-<?= $badge ?>"><?= ucfirst($row['status']) ?></span>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="4" class="text-center text-muted">Belum ada data izin.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <a href="index.php" class="btn btn-secondary mt-4 w-100">⬅️ Kembali ke Dashboard</a>
</div>
</body>
</html>