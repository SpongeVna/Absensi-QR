<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';

$filter_tanggal = $_GET['tanggal'] ?? '';
$success = '';

// Query dasar
$sql = "
    SELECT a.*, u.nama 
    FROM absensi a
    JOIN users u ON a.user_id = u.id
";

if ($filter_tanggal) {
    $sql .= " WHERE a.tanggal = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $filter_tanggal);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query($sql . " ORDER BY a.tanggal DESC, a.waktu DESC");
}

// Export Excel
if (isset($_GET['export']) && $filter_tanggal) {
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=rekap_{$filter_tanggal}.xls");
    echo "<table border='1'><tr><th>Nama</th><th>Tanggal</th><th>Waktu</th><th>Status</th><th>Keterangan</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['nama']}</td>
                <td>{$row['tanggal']}</td>
                <td>{$row['waktu']}</td>
                <td>{$row['status']}</td>
                <td>{$row['keterangan']}</td>
              </tr>";
    }
    echo "</table>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Kehadiran - Absensi QR 2.0</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <h3 class="mb-4">📊 Rekap Kehadiran Mahasiswa</h3>

    <form class="d-flex justify-content-between align-items-end mb-3" method="GET">
        <div class="input-group" style="max-width: 300px;">
            <input type="date" name="tanggal" class="form-control" value="<?= htmlspecialchars($filter_tanggal) ?>">
            <button class="btn btn-outline-secondary" type="submit">🔍 Filter</button>
        </div>
        <?php if ($filter_tanggal): ?>
            <a href="?tanggal=<?= $filter_tanggal ?>&export=true" class="btn btn-success">📥 Export ke Excel</a>
        <?php endif; ?>
    </form>

    <div class="table-responsive card p-3 shadow-sm">
        <table class="table table-bordered table-hover">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Tanggal</th>
                    <th>Waktu</th>
                    <th>Status</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): $no = 1; ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['nama']) ?></td>
                            <td><?= htmlspecialchars($row['tanggal']) ?></td>
                            <td><?= htmlspecialchars($row['waktu']) ?></td>
                            <td><?= htmlspecialchars($row['status']) ?></td>
                            <td><?= htmlspecialchars($row['keterangan']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="text-center text-muted">Tidak ada data absensi.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <a href="index.php" class="btn btn-secondary mt-4 w-100">⬅️ Kembali ke Dashboard</a>
</div>

</body>
</html>