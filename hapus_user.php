<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/clear_error.php';


if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'] ?? 0;
$hapus = $conn->prepare("DELETE FROM users WHERE id = ?");
$hapus->bind_param("i", $id);

if ($hapus->execute()) {
    header("Location: kelola_user.php");
} else {
    echo "Gagal menghapus user.";
}
?>