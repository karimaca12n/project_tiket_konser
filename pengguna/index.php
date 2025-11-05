<?php
session_start();
require_once '../connection.php';

// Jika user belum login, redirect ke guest page
if (!isset($_SESSION['user_id'])) {
    header("Location: ../guest.php");
    exit();
}

// Ambil data konser
$query_konser = "SELECT id, name_konser, lokasi, langgal, langa, jumlah_bed FROM konser ORDER BY langgal ASC";
$result_konser = $mysqli->query($query_konser);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - Tiket Konser</title>
    <link rel="stylesheet" href="../assets/pengguna.css">
</head>
<body>
    <div class="header">
        <div class="container">
            <h1>Tiket Konser</h1>
            <div class="user-info">
                <span>Halo, <?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?>!</span>
                <a href="riwayat.php" class="btn btn-secondary">Riwayat Pesanan</a>
                <a href="logout.php" class="btn btn-secondary">Logout</a>
            </div>
        </div>
    </div>

    <div class="container">
        <h2>Daftar Konser Tersedia</h2>
        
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
                            <?php if ($konser['jumlah_bed'] > 0): ?>
                                <a href="pesan_tiket.php?id=<?php echo $konser['id']; ?>" class="btn btn-primary">
                                    Pesan Tiket
                                </a>
                            <?php else: ?>
                                <button class="btn btn-disabled" disabled>
                                    Tiket Habis
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-info">
                Tidak ada konser yang tersedia saat ini.
            </div>
        <?php endif; ?>
    </div>
</body>
</html>