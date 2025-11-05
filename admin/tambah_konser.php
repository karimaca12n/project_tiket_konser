<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

include '../connection.php';

// Tambah data konser
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $tanggal = $_POST['tanggal'];
    $lokasi = $_POST['lokasi'];
    $harga = $_POST['harga'];

    // Validasi input
    if (empty($nama) || empty($tanggal) || empty($lokasi) || empty($harga)) {
        $error = "Semua field wajib harus diisi!";
    } else {
        // Gunakan prepared statement untuk keamanan
        $sql = "INSERT INTO konser (name_konser, langgal, lokasi, langa) VALUES (?, ?, ?, ?)";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("sssi", $nama, $tanggal, $lokasi, $harga);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = "Konser '$nama' berhasil ditambahkan!";
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Error: " . $mysqli->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Konser - Admin Panel</title>
    <link rel="stylesheet" href="../assets/admin.css">
</head>
<body>
    <div class="admin-container">
        <div class="admin-nav">
            <h1>🎵 Tambah Konser Baru</h1>
            <ul>
                <li><a href="dashboard.php">🏠 Dashboard</a></li>
                <li><a href="tambah_konser.php" class="active">➕ Tambah Konser</a></li>
                <li><a href="logout.php">🚪 Logout</a></li>
            </ul>
        </div>

        <div class="form-container">
            <h2>➕ Tambah Konser Baru</h2>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label for="nama">Nama Konser:</label>
                    <input type="text" id="nama" name="nama" value="<?= isset($_POST['nama']) ? htmlspecialchars($_POST['nama']) : ''; ?>" required placeholder="Contoh: Konser Dewa 19">
                </div>

                <div class="form-group">
                    <label for="tanggal">Tanggal Konser:</label>
                    <input type="date" id="tanggal" name="tanggal" value="<?= isset($_POST['tanggal']) ? $_POST['tanggal'] : ''; ?>" required>
                </div>

                <div class="form-group">
                    <label for="lokasi">Lokasi:</label>
                    <input type="text" id="lokasi" name="lokasi" value="<?= isset($_POST['lokasi']) ? htmlspecialchars($_POST['lokasi']) : ''; ?>" required placeholder="Contoh: GBK Jakarta">
                </div>

                <div class="form-group">
                    <label for="harga">Harga Tiket (Rp):</label>
                    <input type="number" id="harga" name="harga" value="<?= isset($_POST['harga']) ? $_POST['harga'] : ''; ?>" min="0" required placeholder="500000">
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-success">💾 Simpan Konser</button>
                    <a href="dashboard.php" class="btn btn-secondary">↩️ Kembali</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>