<?php
session_start();
require_once '../connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: riwayat.php");
    exit();
}

$pemesanan_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// PROSES PEMBAYARAN LANGSUNG - dengan created_at jika ada
$query_update = "UPDATE pemesanan SET status = 'paid' 
                 WHERE id = ? AND user_id = ? AND status = 'pending'";
$stmt_update = $mysqli->prepare($query_update);
$stmt_update->bind_param("ii", $pemesanan_id, $user_id);

if ($stmt_update->execute()) {
    $_SESSION['success'] = "✅ Pembayaran berhasil! Tiket Anda telah dikonfirmasi.";
} else {
    $_SESSION['error'] = "❌ Gagal memproses pembayaran.";
}

// LANGSUNG KEMBALI KE RIWAYAT
header("Location: riwayat.php");
exit();
?>