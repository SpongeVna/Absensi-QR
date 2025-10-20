<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';

// Proses update status izin
if (isset($_GET['aksi']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $aksi = $_GET['aksi'];

    if (in_array($aksi, ['diterima', 'ditolak'])) {
        $stmt = $conn->prepare("UPDATE izin_mahasiswa SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $aksi, $id);
        $stmt->execute();
        header("Location: izin-list.php?msg=$aksi");
        exit;
    }
}

// Ambil data izin mahasiswa
$query = "
    SELECT i.*, u.nama 
    FROM izin_mahasiswa i
    JOIN users u ON i.user_id = u.id
    ORDER BY i.tanggal DESC
";
$izin = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Izin Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h3 class="mb-4">📩 Daftar Izin Mahasiswa</h3>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success">
            ✅ Izin berhasil di-<?= htmlspecialchars($_GET['msg']) ?>.
        </div>
    <?php endif; ?>

    <div class="table-responsive card shadow-sm p-3">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Tanggal</th>
                    <th>Alasan</th>
                    <th>Bukti Izin</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($izin->num_rows > 0): $no = 1; ?>
                    <?php while ($row = $izin->fetch_assoc()): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['nama']) ?></td>
                            <td><?= htmlspecialchars($row['tanggal']) ?></td>
                            <td><?= nl2br(htmlspecialchars($row['alasan'])) ?></td>
                            <td>
                                <?php if ($row['file_bukti']): ?>
                                    <a href="../uploads/<?= htmlspecialchars($row['file_bukti']) ?>" target="_blank" class="btn btn-sm btn-outline-primary">📎 Lihat</a>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php
                                $badge = [
                                    'menunggu' => 'warning',
                                    'diterima' => 'success',
                                    'ditolak' => 'danger'
                                ];
                                ?>
                                <span class="badge bg-<?= $badge[$row['status']] ?? 'secondary' ?>">
                                    <?= ucfirst($row['status']) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($row['status'] === 'menunggu'): ?>
                                    <a href="?aksi=diterima&id=<?= $row['id'] ?>" class="btn btn-sm btn-success" onclick="return confirm('Terima izin ini?')">✅ Terima</a>
                                    <a href="?aksi=ditolak&id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Tolak izin ini?')">❌ Tolak</a>
                                <?php else: ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="7" class="text-center text-muted">Belum ada permohonan izin.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <a href="index.php" class="btn btn-secondary mt-4 w-100">⬅️ Kembali ke Dashboard</a>
</div>
</body>
</html>