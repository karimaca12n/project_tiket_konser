<?php
session_start();
include '../connection.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

// Ambil data pesanan yang sudah PAID saja - SESUAIKAN DENGAN STRUKTUR TABEL
$result = mysqli_query($mysqli, "
    SELECT p.*, k.name_konser, k.langgal, k.lokasi, u.nama_lengkap, u.email 
    FROM pemesanan p 
    JOIN konser k ON p.konser_id = k.id 
    JOIN users u ON p.user_id = u.id 
    WHERE p.status = 'paid'
    ORDER BY p.created_at DESC
");

// Hitung total pendapatan dari pesanan PAID
$total_pendapatan_result = mysqli_query($mysqli, "
    SELECT SUM(total_harga) as total_pendapatan 
    FROM pemesanan 
    WHERE status = 'paid'
");
$total_pendapatan = mysqli_fetch_assoc($total_pendapatan_result)['total_pendapatan'] ?? 0;

// Hitung total tiket terjual
$total_tiket_result = mysqli_query($mysqli, "
    SELECT SUM(jumlah_tiket) as total_tiket 
    FROM pemesanan 
    WHERE status = 'paid'
");
$total_tiket = mysqli_fetch_assoc($total_tiket_result)['total_tiket'] ?? 0;

// Hitung total pesanan paid
$total_pesanan = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pesanan Terjual - TiketKonser</title>
  <link rel="stylesheet" href="../assets/admin.css">
</head>
<body>
  <div class="admin-container">
    <!-- Navigation -->
    <div class="admin-nav">
      <h1>🎵 Pesanan Terjual</h1>
      <ul>
        <li><a href="dashboard.php">🏠 Dashboard</a></li>
        <li><a href="list_konser.php">📋 Daftar Konser</a></li>
        <li><a href="tambah_konser.php">➕ Tambah Konser</a></li>
        <li><a href="kelola_pesanan.php" class="active">💰 Pesanan Terjual</a></li>
        <li><a href="logout.php">🚪 Logout</a></li>
      </ul>
    </div>

    <!-- Tombol Kembali ke Dashboard -->
    <div style="margin-bottom: 20px;">
      <a href="dashboard.php" 
         style="background: #3498db; color: white; padding: 10px 20px; border: none; border-radius: 5px; font-size: 14px; font-weight: bold; cursor: pointer; text-decoration: none; transition: background 0.3s; display: inline-block;"
         onmouseover="this.style.background='#2980b9'"
         onmouseout="this.style.background='#3498db'">
        ← Kembali ke Dashboard
      </a>
    </div>

    <!-- Alert Messages -->
    <?php if (isset($_SESSION['success'])): ?>
      <div class="alert alert-success">
        ✅ <?= $_SESSION['success']; ?>
        <?php unset($_SESSION['success']); ?>
      </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
      <div class="alert alert-error">
        ❌ <?= $_SESSION['error']; ?>
        <?php unset($_SESSION['error']); ?>
      </div>
    <?php endif; ?>

    <!-- Statistik Pendapatan -->
    <div class="stats-container">
      <div class="stat-card">
        <h3>Total Pendapatan</h3>
        <div class="number" style="color: #27ae60;">
          Rp<?= number_format($total_pendapatan, 0, ',', '.') ?>
        </div>
        <p style="color: #7f8c8d; margin-top: 10px; font-size: 14px;">Dari semua penjualan</p>
      </div>
      <div class="stat-card">
        <h3>Tiket Terjual</h3>
        <div class="number" style="color: #3498db;"><?= $total_tiket ?></div>
        <p style="color: #7f8c8d; margin-top: 10px; font-size: 14px;">Total tiket paid</p>
      </div>
      <div class="stat-card">
        <h3>Total Pesanan</h3>
        <div class="number"><?= $total_pesanan ?></div>
        <p style="color: #7f8c8d; margin-top: 10px; font-size: 14px;">Pesanan sukses</p>
      </div>
      <div class="stat-card">
        <h3>Rata-rata</h3>
        <div class="number" style="color: #e74c3c;">
          Rp<?= $total_pesanan > 0 ? number_format($total_pendapatan / $total_pesanan, 0, ',', '.') : 0 ?>
        </div>
        <p style="color: #7f8c8d; margin-top: 10px; font-size: 14px;">Per pesanan</p>
      </div>
    </div>

    <!-- Header -->
    <div style="margin-bottom: 25px; padding: 20px; background: white; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
      <div>
        <h2 style="color: #2c3e50; margin: 0; font-size: 28px;">💰 Daftar Pesanan Terjual</h2>
        <p style="color: #7f8c8d; margin: 5px 0 0 0; font-size: 14px;">
          Hanya menampilkan pesanan yang sudah dibayar (status: PAID)
        </p>
      </div>
    </div>

    <!-- Tabel Pesanan Terjual -->
    <div class="data-table">
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Konser</th>
            <th>Pemesan</th>
            <th>Jumlah Tiket</th>
            <th>Total Harga</th>
            <th>Tanggal Pesan</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php if (mysqli_num_rows($result) > 0): ?>
            <?php 
            mysqli_data_seek($result, 0); // Reset pointer
            while($row = mysqli_fetch_assoc($result)): 
            ?>
              <tr>
                <td>
                  <strong>#<?= $row['id'] ?></strong>
                </td>
                <td>
                  <strong><?= htmlspecialchars($row['name_konser']) ?></strong><br>
                  <small style="color: #7f8c8d;">
                    📅 <?= date('d M Y', strtotime($row['langgal'])) ?><br>
                    📍 <?= htmlspecialchars($row['lokasi']) ?>
                  </small>
                </td>
                <td>
                  <strong><?= htmlspecialchars($row['nama_lengkap']) ?></strong><br>
                  <small style="color: #7f8c8d;">📧 <?= htmlspecialchars($row['email']) ?></small>
                </td>
                <td>
                  <span style="font-weight: bold; color: #3498db;">
                    <?= $row['jumlah_tiket'] ?> tiket
                  </span>
                </td>
                <td>
                  <strong style="color: #27ae60;">
                    Rp<?= number_format($row['total_harga'], 0, ',', '.') ?>
                  </strong>
                </td>
                <td>
                  <?= date('d M Y', strtotime($row['created_at'])) ?><br>
                  <small style="color: #7f8c8d;">
                    <?= date('H:i', strtotime($row['created_at'])) ?>
                  </small>
                </td>
                <td>
                  <span style="background: #27ae60; color: white; padding: 6px 12px; border-radius: 15px; font-size: 12px; font-weight: bold;">
                    PAID
                  </span>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="7" style="text-align: center; padding: 40px;">
                <div style="color: #7f8c8d; font-size: 18px; margin-bottom: 15px;">
                  💰 Belum ada pesanan terjual
                </div>
                <p style="color: #95a5a6;">Pesanan yang sudah dibayar akan muncul di sini</p>
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <!-- Ringkasan Pendapatan -->
    <?php if ($total_pesanan > 0): ?>
    <div style="margin-top: 25px; padding: 20px; background: #27ae60; border-radius: 10px; color: white;">
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; text-align: center;">
        <div>
          <div style="font-size: 20px; font-weight: bold;">Rp<?= number_format($total_pendapatan, 0, ',', '.') ?></div>
          <div style="font-size: 14px; opacity: 0.9;">Total Pendapatan</div>
        </div>
        <div>
          <div style="font-size: 20px; font-weight: bold;"><?= $total_tiket ?></div>
          <div style="font-size: 14px; opacity: 0.9;">Tiket Terjual</div>
        </div>
        <div>
          <div style="font-size: 20px; font-weight: bold;"><?= $total_pesanan ?></div>
          <div style="font-size: 14px; opacity: 0.9;">Transaksi Sukses</div>
        </div>
        <div>
          <div style="font-size: 20px; font-weight: bold;">
            Rp<?= $total_tiket > 0 ? number_format($total_pendapatan / $total_tiket, 0, ',', '.') : 0 ?>
          </div>
          <div style="font-size: 14px; opacity: 0.9;">Rata-rata per Tiket</div>
        </div>
      </div>
    </div>
    <?php endif; ?>
  </div>
</body>
</html>