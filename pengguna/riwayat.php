<?php
session_start();
require_once '../connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Proses batalkan pesanan
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['batalkan_pesanan'])) {
    $pemesanan_id = $_POST['pemesanan_id'];
    
    $mysqli->begin_transaction();
    try {
        // Ambil data pemesanan untuk mengembalikan stok
        $query_get_pesanan = "SELECT konser_id, jumlah_tiket FROM pemesanan WHERE id = ? AND user_id = ? AND status = 'pending'";
        $stmt_get = $mysqli->prepare($query_get_pesanan);
        $stmt_get->bind_param("ii", $pemesanan_id, $user_id);
        $stmt_get->execute();
        $result_get = $stmt_get->get_result();
        $pesanan_data = $result_get->fetch_assoc();
        
        if ($pesanan_data) {
            // Update status pemesanan menjadi cancelled
            $query_batalkan = "UPDATE pemesanan SET status = 'cancelled' WHERE id = ? AND user_id = ?";
            $stmt_batalkan = $mysqli->prepare($query_batalkan);
            $stmt_batalkan->bind_param("ii", $pemesanan_id, $user_id);
            $stmt_batalkan->execute();
            
            // Kembalikan stok tiket
            $query_kembalikan_stok = "UPDATE konser SET jumlah_bed = jumlah_bed + ? WHERE id = ?";
            $stmt_stok = $mysqli->prepare($query_kembalikan_stok);
            $stmt_stok->bind_param("ii", $pesanan_data['jumlah_tiket'], $pesanan_data['konser_id']);
            $stmt_stok->execute();
            
            $mysqli->commit();
            $_SESSION['success'] = "Pesanan berhasil dibatalkan dan stok tiket telah dikembalikan.";
        } else {
            throw new Exception("Pesanan tidak ditemukan atau sudah diproses.");
        }
        
    } catch (Exception $e) {
        $mysqli->rollback();
        $_SESSION['error'] = "Gagal membatalkan pesanan: " . $e->getMessage();
    }
    
    header("Location: riwayat.php");
    exit();
}

// Ambil riwayat pesanan user
$query = "SELECT p.*, k.name_konser, k.lokasi, k.langgal, k.langa 
          FROM pemesanan p 
          JOIN konser k ON p.konser_id = k.id 
          WHERE p.user_id = ? 
          ORDER BY 
            CASE 
                WHEN p.status = 'pending' THEN 1
                WHEN p.status = 'paid' THEN 2
                ELSE 3
            END,
            p.created_at DESC";
$stmt = $mysqli->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan - Tiket Konser</title>
    <link rel="stylesheet" href="../assets/pengguna.css">
</head>
<body>
    <div class="header">
        <div class="container">
            <h1>Tiket Konser</h1>
            <div class="user-info">
                <span>Halo, <?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?>!</span>
                <a href="index.php" class="btn btn-secondary">Beranda</a>
                <a href="logout.php" class="btn btn-secondary">Logout</a>
            </div>
        </div>
    </div>

    <div class="container">
        <h2>Riwayat Pesanan Tiket</h2>
        
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                ✅ <?php echo $_SESSION['success']; ?>
                <?php unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error">
                ❌ <?php echo $_SESSION['error']; ?>
                <?php unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>
        
        <?php if ($result->num_rows > 0): ?>
            <div class="pesanan-list">
                <?php while ($pesanan = $result->fetch_assoc()): ?>
                    <div class="pesanan-card">
                        <div class="pesanan-header">
                            <h3><?php echo htmlspecialchars($pesanan['name_konser']); ?></h3>
                            <span class="status-badge status-<?php echo $pesanan['status']; ?>">
                                <?php 
                                if ($pesanan['status'] == 'pending') echo 'Menunggu Pembayaran';
                                elseif ($pesanan['status'] == 'paid') echo 'Terkonfirmasi';
                                elseif ($pesanan['status'] == 'cancelled') echo 'Dibatalkan';
                                else echo ucfirst($pesanan['status']); 
                                ?>
                            </span>
                        </div>
                        
                        <div class="pesanan-detail">
                            <div class="detail-item">
                                <strong>ID Pesanan:</strong>
                                <span>#<?php echo $pesanan['id']; ?></span>
                            </div>
                            <div class="detail-item">
                                <strong>Tanggal Konser:</strong>
                                <span><?php echo date('d M Y', strtotime($pesanan['langgal'])); ?></span>
                            </div>
                            <div class="detail-item">
                                <strong>Lokasi:</strong>
                                <span><?php echo htmlspecialchars($pesanan['lokasi']); ?></span>
                            </div>
                            <div class="detail-item">
                                <strong>Jumlah Tiket:</strong>
                                <span><?php echo $pesanan['jumlah_tiket']; ?> tiket</span>
                            </div>
                            <div class="detail-item">
                                <strong>Harga per Tiket:</strong>
                                <span>Rp <?php echo number_format($pesanan['langa'], 0, ',', '.'); ?></span>
                            </div>
                            <div class="detail-item">
                                <strong>Total Harga:</strong>
                                <span class="total-harga">Rp <?php echo number_format($pesanan['total_harga'], 0, ',', '.'); ?></span>
                            </div>
                            <div class="detail-item">
                                <strong>Tanggal Pesan:</strong>
                                <span><?php echo date('d M Y H:i', strtotime($pesanan['created_at'])); ?></span>
                            </div>
                        </div>
                        
                        <div class="pesanan-actions">
                            <?php if ($pesanan['status'] == 'paid'): ?>
                                <a href="cetak_tiket.php?id=<?php echo $pesanan['id']; ?>" class="btn btn-primary" target="_blank">
                                    🖨️ Cetak Tiket
                                </a>
                                <span class="info-success">✅ Pembayaran sudah dikonfirmasi</span>
                                
                            <?php elseif ($pesanan['status'] == 'pending'): ?>
                                <!-- TOMBOL BAYAR -->
                                <a href="proses_bayar.php?id=<?php echo $pesanan['id']; ?>" class="btn btn-success">
                                    💳 Bayar Sekarang
                                </a>
                                
                                <!-- TOMBOL BATALKAN PESANAN -->
                                <form method="POST" action="" class="batalkan-form" onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')">
                                    <input type="hidden" name="pemesanan_id" value="<?php echo $pesanan['id']; ?>">
                                    <button type="submit" name="batalkan_pesanan" class="btn btn-danger">
                                        ❌ Batalkan Pesanan
                                    </button>
                                </form>
                                
                                <span class="info-pending">⏳ Menunggu pembayaran</span>
                                
                            <?php elseif ($pesanan['status'] == 'cancelled'): ?>
                                <span class="info-cancelled">❌ Pesanan telah dibatalkan</span>
                                
                            <?php else: ?>
                                <span class="info-cancelled">❌ Status tidak dikenali</span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon">📭</div>
                <h3>Belum ada pesanan</h3>
                <p>Anda belum melakukan pemesanan tiket konser.</p>
                <a href="index.php" class="btn btn-primary">Pesan Tiket Sekarang</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>