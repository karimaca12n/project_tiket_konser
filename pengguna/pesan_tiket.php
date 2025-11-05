<?php
session_start();
require_once '../connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Ambil ID konser dari URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$konser_id = $_GET['id'];

// Ambil data konser
$query_konser = "SELECT * FROM konser WHERE id = ?";
$stmt = $mysqli->prepare($query_konser);
$stmt->bind_param("i", $konser_id);
$stmt->execute();
$result_konser = $stmt->get_result();

if ($result_konser->num_rows === 0) {
    header("Location: index.php");
    exit();
}

$konser = $result_konser->fetch_assoc();

// Proses pemesanan jika form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $jumlah_tiket = $_POST['jumlah_tiket'];
    $total_harga = $jumlah_tiket * $konser['langa'];
    
    // Insert ke tabel pemesanan
    $query_insert = "INSERT INTO pemesanan (user_id, konser_id, jumlah_tiket, total_harga, status) VALUES (?, ?, ?, ?, 'pending')";
    $stmt_insert = $mysqli->prepare($query_insert);
    $stmt_insert->bind_param("iiid", $_SESSION['user_id'], $konser_id, $jumlah_tiket, $total_harga);
    
    if ($stmt_insert->execute()) {
        $_SESSION['success'] = "Pemesanan berhasil! Silakan lanjutkan pembayaran.";
        header("Location: riwayat.php");
        exit();
    } else {
        $error = "Terjadi kesalahan saat memproses pemesanan.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Tiket - <?php echo htmlspecialchars($konser['name_konser']); ?></title>
    <link rel="stylesheet" href="../assets/pengguna.css">
</head>
<body>
    <div class="header">
        <div class="container">
            <h1>Tiket Konser</h1>
            <div class="user-info">
                <span>Halo, <?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?>!</span>
                <a href="index.php" class="btn btn-secondary">Kembali</a>
                <a href="riwayat.php" class="btn btn-secondary">Riwayat Pesanan</a>
                <a href="logout.php" class="btn btn-secondary">Logout</a>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="content-container">
            <div class="content-header">
                <h2>Pesan Tiket - <?php echo htmlspecialchars($konser['name_konser']); ?></h2>
            </div>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <div class="content-body">
                <div class="pemesanan-container">
                    <div class="detail-card">
                        <h3>Detail Konser</h3>
                        <div class="pemesanan-detail">
                            <div class="detail-row">
                                <span class="detail-label">Nama Konser:</span>
                                <span class="detail-value"><?php echo htmlspecialchars($konser['name_konser']); ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Tanggal:</span>
                                <span class="detail-value"><?php echo date('d M Y', strtotime($konser['langgal'])); ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Lokasi:</span>
                                <span class="detail-value"><?php echo htmlspecialchars($konser['lokasi']); ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Harga per Tiket:</span>
                                <span class="detail-value">Rp <?php echo number_format($konser['langa'], 0, ',', '.'); ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Tiket Tersedia:</span>
                                <span class="detail-value"><?php echo $konser['jumlah_bed']; ?></span>
                            </div>
                        </div>
                    </div>
                    
                    <form method="POST" class="pesan-form">
                        <div class="form-group">
                            <label for="jumlah_tiket">Jumlah Tiket:</label>
                            <input type="number" id="jumlah_tiket" name="jumlah_tiket" min="1" max="<?php echo $konser['jumlah_bed']; ?>" required class="form-control">
                        </div>
                        
                        <div class="total-harga-container">
                            <div class="total-label">Total Harga</div>
                            <div class="total-amount">Rp <span id="total_harga">0</span></div>
                        </div>
                        
                        <div class="pemesanan-actions">
                            <button type="submit" class="btn btn-success">Pesan Sekarang</button>
                            <a href="index.php" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Hitung total harga secara real-time
        const hargaPerTiket = <?php echo $konser['langa']; ?>;
        const jumlahTiketInput = document.getElementById('jumlah_tiket');
        const totalHargaSpan = document.getElementById('total_harga');
        
        jumlahTiketInput.addEventListener('input', function() {
            const jumlahTiket = parseInt(this.value) || 0;
            const totalHarga = jumlahTiket * hargaPerTiket;
            totalHargaSpan.textContent = totalHarga.toLocaleString('id-ID');
        });
    </script>
</body>
</html>