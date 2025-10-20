<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';

$success = '';
$error = '';
$edit_data = null;

// Proses hapus
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $conn->query("DELETE FROM absensi WHERE id = $id");
    header("Location: absen-manual.php?msg=deleted");
    exit;
}

// Ambil data mahasiswa
$mahasiswa = $conn->query("SELECT id, nama FROM users WHERE role = 'mahasiswa'");

// Proses submit absensi manual
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan'])) {
    $user_id = $_POST['user_id'];
    $tanggal = $_POST['tanggal'];
    $waktu = $_POST['waktu'];
    $status = $_POST['status'];
    $keterangan = $_POST['keterangan'];

    if (isset($_POST['edit_id']) && !empty($_POST['edit_id'])) {
        $edit_id = $_POST['edit_id'];
        $stmt = $conn->prepare("UPDATE absensi SET user_id=?, tanggal=?, waktu=?, status=?, keterangan=? WHERE id=?");
        $stmt->bind_param("issssi", $user_id, $tanggal, $waktu, $status, $keterangan, $edit_id);
    } else {
        $stmt = $conn->prepare("INSERT INTO absensi (user_id, tanggal, waktu, status, keterangan) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("issss", $user_id, $tanggal, $waktu, $status, $keterangan);
    }

    if ($stmt->execute()) {
        $success = "✅ Absensi berhasil disimpan.";
    } else {
        $error = "❌ Gagal menyimpan data: " . $conn->error;
    }
}

// Proses edit: ambil data ke form
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $result = $conn->query("SELECT * FROM absensi WHERE id = $id");
    $edit_data = $result->fetch_assoc();
}

// Filter tanggal
$filter_tanggal = $_GET['tanggal'] ?? date('Y-m-d');
$query = $conn->query("SELECT a.*, u.nama FROM absensi a JOIN users u ON a.user_id = u.id WHERE a.tanggal = '$filter_tanggal' ORDER BY a.waktu DESC");

// Simpan hasil query ke array agar bisa digunakan berulang
$data_absensi = [];
while ($row = $query->fetch_assoc()) {
    $data_absensi[] = $row;
}

// Export ke Excel
if (isset($_GET['export']) && $_GET['tanggal']) {
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=absensi_{$filter_tanggal}.xls");
    echo "<table border='1'><tr><th>Nama</th><th>Tanggal</th><th>Waktu</th><th>Status</th><th>Keterangan</th></tr>";
    foreach ($data_absensi as $row) {
        echo "<tr><td>{$row['nama']}</td><td>{$row['tanggal']}</td><td>{$row['waktu']}</td><td>{$row['status']}</td><td>{$row['keterangan']}</td></tr>";
    }
    echo "</table>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Absensi Manual Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h3 class="mb-4">📝 Absensi Manual Mahasiswa</h3>

    <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

    <form method="POST" class="card p-4 shadow-sm mb-4">
        <input type="hidden" name="edit_id" value="<?= $edit_data['id'] ?? '' ?>">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Nama Mahasiswa</label>
                <select name="user_id" class="form-select" required>
                    <option value="">-- Pilih Mahasiswa --</option>
                    <?php $mahasiswa->data_seek(0); while ($row = $mahasiswa->fetch_assoc()): ?>
                        <option value="<?= $row['id'] ?>" <?= (isset($edit_data) && $edit_data['user_id'] == $row['id']) ? 'selected' : '' ?>>
                            <?= $row['nama'] ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Tanggal</label>
                <input type="date" name="tanggal" class="form-control" value="<?= $edit_data['tanggal'] ?? date('Y-m-d') ?>" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Waktu</label>
                <input type="time" name="waktu" class="form-control" value="<?= $edit_data['waktu'] ?? date('H:i:s') ?>" required>
            </div>
            <div class="col-md-2">
                <label class="form-label">Status</label>
                <select name="status" class="form-select" required>
                    <?php foreach (["Hadir", "Telat", "Izin", "Alfa"] as $s): ?>
                        <option value="<?= $s ?>" <?= (isset($edit_data) && $edit_data['status'] == $s) ? 'selected' : '' ?>>
                            <?= $s ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-12">
                <label class="form-label">Keterangan</label>
                <input type="text" name="keterangan" class="form-control" value="<?= $edit_data['keterangan'] ?? '' ?>">
            </div>
        </div>
        <button class="btn btn-primary mt-4 w-100" name="simpan"><?= isset($edit_data) ? 'Update Absensi' : 'Simpan Absensi' ?></button>
    </form>

    <form class="d-flex justify-content-between mb-3" method="GET">
        <div class="input-group" style="max-width: 300px;">
            <input type="date" name="tanggal" class="form-control" value="<?= $filter_tanggal ?>">
            <button class="btn btn-outline-secondary" type="submit">🔍 Filter</button>
        </div>
        <a href="?tanggal=<?= $filter_tanggal ?>&export=true" class="btn btn-success">📥 Export ke Excel</a>
    </form>

    <div class="table-responsive card p-3 shadow-sm">
        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Tanggal</th>
                    <th>Waktu</th>
                    <th>Status</th>
                    <th>Keterangan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($data_absensi) > 0): $no = 1; ?>
                    <?php foreach ($data_absensi as $row): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $row['nama'] ?></td>
                            <td><?= $row['tanggal'] ?></td>
                            <td><?= $row['waktu'] ?></td>
                            <td><?= $row['status'] ?></td>
                            <td><?= $row['keterangan'] ?></td>
                            <td>
                                <a href="?edit=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                <a href="?hapus=<?= $row['id'] ?>" onclick="return confirm('Hapus data ini?')" class="btn btn-sm btn-danger">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="7" class="text-center text-muted">Tidak ada data absensi.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <a href="index.php" class="btn btn-secondary mt-4 w-100">⬅️ Kembali ke Dashboard</a>    
</div>
</body>
</html>