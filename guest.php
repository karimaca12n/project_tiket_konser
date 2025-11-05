<?php
session_start();
require_once 'connection.php';

// Ambil data konser untuk ditampilkan ke guest
$query_konser = "SELECT id, name_konser, lokasi, langgal, langa, jumlah_bed FROM konser ORDER BY langgal ASC";
$result_konser = $mysqli->query($query_konser);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Konser - Tiket Konser</title>
    <link rel="stylesheet" href="assets/pengguna.css">
</head>
<body>
    <div class="header">
        <div class="container">
            <h1>Tiket Konser</h1>
            <div class="user-info">
                <span>Halo, Guest!</span>
                <a href="pengguna/login.php" class="btn btn-primary">🔐 Login untuk Pesan</a>
                <a href="pengguna/register.php" class="btn btn-secondary">📝 Daftar Akun</a>
            </div>
        </div>
    </div>

    <div class="container">
        <h2>Daftar Konser Tersedia</h2>
        <div class="alert alert-info">
            🔍 Anda sedang melihat sebagai guest. <strong>Login terlebih dahulu untuk memesan tiket.</strong>
        </div>
        
        <?php if ($result_konser->num_rows > 0): ?>
            <div class="konser-grid">
                <?php while ($konser = $result_konser->fetch_assoc()): ?>
                    <div class="konser-card">
                        <div class="konser-info">
                            <h3><?php echo htmlspecialchars($konser['name_konser']); ?></h3>
                            <p class="konser-date">
                                <strong>Tanggal:</strong> <?php echo date('d M Y', strtotime($konser['langgal'])); ?>
                            </p>
                            <p class="konser-location">
                                <strong>Lokasi:</strong> <?php echo htmlspecialchars($konser['lokasi']); ?>
                            </p>
                            <p class="konser-price">
                                <strong>Harga:</strong> Rp <?php echo number_format($konser['langa'], 0, ',', '.'); ?>
                            </p>
                            <p class="konser-stock">
                                <strong>Tiket Tersedia:</strong> <?php echo $konser['jumlah_bed']; ?>
                            </p>
                        </div>
                        <div class="konser-actions">
                            <!-- Tombol disabled untuk guest -->
                            <button class="btn btn-secondary" disabled>
                                🔐 Login untuk Pesan
                            </button>
                            <small style="display: block; margin-top: 8px; color: #7f8c8d;">
                                Silakan login untuk memesan tiket
                            </small>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon">📭</div>
                <h3>Belum ada konser</h3>
                <p>Tidak ada konser yang tersedia saat ini.</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>