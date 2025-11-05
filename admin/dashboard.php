<?php
session_start();
include '../connection.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

// Ambil data konser dari database - SESUAIKAN DENGAN STRUKTUR TABEL
$result = mysqli_query($mysqli, "SELECT * FROM konser ORDER BY langgal DESC");
$total_konser = mysqli_num_rows($result);

// Hitung konser mendatang
$today = date('Y-m-d');
$result_upcoming = mysqli_query($mysqli, "SELECT COUNT(*) as total FROM konser WHERE langgal >= '$today'");
$upcoming = mysqli_fetch_assoc($result_upcoming);

// Hitung total tiket terjual dan pendapatan - SESUAIKAN DENGAN NAMA TABEL
$result_sales = mysqli_query($mysqli, "
    SELECT 
        SUM(p.jumlah_tiket) as total_tiket_terjual,
        SUM(p.total_harga) as total_pendapatan
    FROM pemesanan p 
    WHERE p.status = 'paid'
");
$sales = mysqli_fetch_assoc($result_sales);

// Hitung pesanan pending
$result_pending = mysqli_query($mysqli, "SELECT COUNT(*) as total FROM pemesanan WHERE status = 'pending'");
$pending = mysqli_fetch_assoc($result_pending);

// Ambil data tiket terjual per konser dengan stok tersisa - SESUAIKAN DENGAN STRUKTUR
$result_konser_sales = mysqli_query($mysqli, "
    SELECT 
        k.id,
        k.name_konser as nama_konser,
        k.langgal as tanggal,
        k.lokasi,
        k.langa as harga,
        k.jumlah_bed as stok_tiket,
        COALESCE(SUM(p.jumlah_tiket), 0) as tiket_terjual,
        COALESCE(SUM(p.total_harga), 0) as pendapatan,
        (k.jumlah_bed - COALESCE(SUM(p.jumlah_tiket), 0)) as sisa_tiket
    FROM konser k
    LEFT JOIN pemesanan p ON k.id = p.konser_id AND p.status = 'paid'
    GROUP BY k.id
    ORDER BY k.langgal DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin - TiketKonser</title>
  <link rel="stylesheet" href="../assets/admin.css">
</head>
<body>
  <div class="admin-container">
    <!-- Navigation -->
    <div class="admin-nav">
      <h1>🎵 Dashboard Admin TiketKonser</h1>
      <ul>
        <li><a href="dashboard.php" class="active">🏠 Dashboard</a></li>
        <li><a href="list_konser.php">📋 Daftar Konser</a></li>
        <li><a href="tambah_konser.php">➕ Tambah Konser</a></li>
        <li><a href="kelola_pesanan.php">🎫 Kelola Pesanan</a></li>
        <li><a href="logout.php">🚪 Logout</a></li>
      </ul>
    </div>

    <!-- Stats Cards -->
    <div class="stats-container">
      <div class="stat-card">
        <h3>Total Konser</h3>
        <div class="number"><?= $total_konser ?></div>
        <p style="color: #7f8c8d; margin-top: 10px; font-size: 14px;">Semua konser yang tersedia</p>
      </div>
      <div class="stat-card">
        <h3>Konser Mendatang</h3>
        <div class="number"><?= $upcoming['total'] ?></div>
        <p style="color: #7f8c8d; margin-top: 10px; font-size: 14px;">Konser yang akan datang</p>
      </div>
      <div class="stat-card">
        <h3>Tiket Terjual</h3>
        <div class="number"><?= $sales['total_tiket_terjual'] ?? 0 ?></div>
        <p style="color: #7f8c8d; margin-top: 10px; font-size: 14px;">Total tiket paid</p>
      </div>
      <div class="stat-card">
        <h3>Total Pendapatan</h3>
        <div class="number">Rp<?= number_format($sales['total_pendapatan'] ?? 0, 0, ',', '.') ?></div>
        <p style="color: #7f8c8d; margin-top: 10px; font-size: 14px;">Pendapatan paid</p>
      </div>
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

    <!-- Quick Actions -->
    <div style="text-align: center; margin-bottom: 30px;">
      <a href="tambah_konser.php" class="btn btn-success" style="padding: 15px 30px; font-size: 18px; margin: 5px;">
        ➕ Tambah Konser Baru
      </a>
      <a href="kelola_pesanan.php" class="btn" style="padding: 15px 30px; font-size: 18px; margin: 5px;">
        🎫 Kelola Pesanan (<?= $pending['total'] ?? 0 ?> pending)
      </a>
    </div>

    <!-- Tiket Terjual per Konser -->
    <div class="data-table">
      <div style="padding: 20px; border-bottom: 2px solid #ecf0f1;">
        <h2 style="color: #2c3e50; margin: 0; font-size: 24px;">📊 Laporan Tiket Terjual</h2>
        <p style="color: #7f8c8d; margin: 5px 0 0 0; font-size: 14px;">
          Detail penjualan tiket per konser
        </p>
      </div>
      <table>
        <thead>
          <tr>
            <th>Nama Konser</th>
            <th>Tanggal</th>
            <th>Lokasi</th>
            <th>Stok Tiket</th>
            <th>Harga Tiket</th>
            <th>Tiket Terjual</th>
            <th>Sisa Tiket</th>
            <th>Total Pendapatan</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php if (mysqli_num_rows($result_konser_sales) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($result_konser_sales)): ?>
              <?php
              $stok_tiket = $row['stok_tiket'] ?? 0;
              $tiket_terjual = $row['tiket_terjual'] ?? 0;
              $sisa_tiket = $row['sisa_tiket'] ?? $stok_tiket;
              ?>
              <tr>
                <td>
                  <strong><?= htmlspecialchars($row['nama_konser']) ?></strong>
                </td>
                <td>
                  <?= date('d M Y', strtotime($row['tanggal'])) ?>
                  <br>
                  <small style="color: #7f8c8d;"><?= date('H:i', strtotime($row['tanggal'])) ?></small>
                </td>
                <td><?= htmlspecialchars($row['lokasi']) ?></td>
                <td>
                  <span style="font-weight: bold; color: #3498db;">
                    <?= $stok_tiket ?> tiket
                  </span>
                </td>
                <td><strong>Rp<?= number_format($row['harga'], 0, ',', '.') ?></strong></td>
                <td>
                  <span style="font-weight: bold; color: <?= $tiket_terjual > 0 ? '#27ae60' : '#e74c3c' ?>">
                    <?= $tiket_terjual ?> tiket
                  </span>
                </td>
                <td>
                  <span style="font-weight: bold; color: <?= $sisa_tiket > 0 ? '#27ae60' : '#e74c3c' ?>">
                    <?= $sisa_tiket ?> tiket
                  </span>
                </td>
                <td>
                  <strong style="color: #e74c3c;">Rp<?= number_format($row['pendapatan'], 0, ',', '.') ?></strong>
                </td>
                <td>
                  <?php if (strtotime($row['tanggal']) >= strtotime($today)): ?>
                    <?php if ($sisa_tiket > 0): ?>
                      <span style="background: #27ae60; color: white; padding: 5px 10px; border-radius: 15px; font-size: 12px; font-weight: bold;">AKTIF</span>
                    <?php else: ?>
                      <span style="background: #e74c3c; color: white; padding: 5px 10px; border-radius: 15px; font-size: 12px; font-weight: bold;">HABIS</span>
                    <?php endif; ?>
                  <?php else: ?>
                    <span style="background: #95a5a6; color: white; padding: 5px 10px; border-radius: 15px; font-size: 12px; font-weight: bold;">SELESAI</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="9" style="text-align: center; padding: 40px;">
                <div style="color: #7f8c8d; font-size: 18px; margin-bottom: 15px;">
                  📊 Belum ada data penjualan tiket
                </div>
                <p style="color: #95a5a6;">Data penjualan akan muncul ketika ada pesanan tiket</p>
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <!-- All Konser Table -->
    <div class="data-table" style="margin-top: 30px;">
      <div style="padding: 20px; border-bottom: 2px solid #ecf0f1;">
        <h2 style="color: #2c3e50; margin: 0; font-size: 24px;">📋 Semua Konser</h2>
        <p style="color: #7f8c8d; margin: 5px 0 0 0; font-size: 14px;">
          Kelola semua konser yang tersedia
        </p>
      </div>
      <table>
        <thead>
          <tr>
            <th>Nama Konser</th>
            <th>Tanggal</th>
            <th>Lokasi</th>
            <th>Stok Tiket</th>
            <th>Harga</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php 
          // Reset pointer result
          mysqli_data_seek($result, 0);
          if ($total_konser > 0): ?>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
              <?php
              $stok_tiket = $row['jumlah_bed'] ?? 0;
              $status_stok = $stok_tiket > 10 ? 'baik' : ($stok_tiket > 0 ? 'sedikit' : 'habis');
              ?>
              <tr>
                <td>
                  <strong><?= htmlspecialchars($row['name_konser']) ?></strong>
                </td>
                <td><?= date('d M Y', strtotime($row['langgal'])) ?></td>
                <td><?= htmlspecialchars($row['lokasi']) ?></td>
                <td>
                  <span style="font-weight: bold; 
                    color: <?= 
                      $status_stok == 'baik' ? '#27ae60' : 
                      ($status_stok == 'sedikit' ? '#f39c12' : '#e74c3c')
                    ?>">
                    <?= $stok_tiket ?> tiket
                  </span>
                  <?php if ($status_stok == 'sedikit'): ?>
                    <br>
                    <small style="color: #e74c3c;">⚠️ Stok menipis</small>
                  <?php elseif ($status_stok == 'habis'): ?>
                    <br>
                    <small style="color: #e74c3c;">❌ Stok habis</small>
                  <?php endif; ?>
                </td>
                <td><strong style="color: #e74c3c;">Rp<?= number_format($row['langa'], 0, ',', '.') ?></strong></td>
                <td>
                  <a href="edit_konser.php?id=<?= $row['id'] ?>" class="btn">✏️ Edit</a>
                  <a href="hapus_konser.php?id=<?= $row['id'] ?>" class="btn btn-danger" 
                     onclick="return confirm('Yakin hapus <?= htmlspecialchars($row['name_konser']) ?>?')">
                     🗑️ Hapus
                  </a>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="6" style="text-align: center; padding: 40px;">
                <div style="color: #7f8c8d; font-size: 18px; margin-bottom: 15px;">
                  📭 Belum ada data konser
                </div>
                <a href="tambah_konser.php" class="btn btn-success">
                  ➕ Tambah Konser Pertama
                </a>
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <!-- View All Button -->
    <?php if ($total_konser > 0): ?>
    <div style="text-align: center; margin-top: 25px;">
      <a href="list_konser.php" class="btn btn-secondary">
        📋 Lihat Semua Konser
      </a>
    </div>
    <?php endif; ?>
  </div>
</body>
</html>