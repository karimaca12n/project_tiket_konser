<?php
session_start();
include '../connection.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

// Ambil data konser - SESUAIKAN DENGAN STRUKTUR TABEL
$result = mysqli_query($mysqli, "SELECT * FROM konser ORDER BY langgal DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Konser - TiketKonser</title>
  <link rel="stylesheet" href="../assets/admin.css">
</head>
<body>
  <div class="admin-container">
    <!-- Navigation -->
    <div class="admin-nav">
      <h1>🎵 Daftar Konser</h1>
      <ul>
        <li><a href="dashboard.php">🏠 Dashboard</a></li>
        <li><a href="list_konser.php" class="active">📋 Daftar Konser</a></li>
        <li><a href="tambah_konser.php">➕ Tambah Konser</a></li>
        <li><a href="kelola_pesanan.php">🎫 Kelola Pesanan</a></li>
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

    <!-- Header dengan Tombol Tambah -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; padding: 20px; background: white; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
      <div>
        <h2 style="color: #2c3e50; margin: 0; font-size: 28px;">📋 Semua Konser</h2>
        <p style="color: #7f8c8d; margin: 5px 0 0 0; font-size: 14px;">
          Kelola semua konser yang tersedia di sistem
        </p>
      </div>
      <a href="tambah_konser.php" class="btn btn-success" style="padding: 12px 25px; font-size: 16px;">
        ➕ Tambah Konser Baru
      </a>
    </div>

    <!-- Tabel Konser -->
    <div class="data-table">
      <table>
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Konser</th>
            <th>Tanggal</th>
            <th>Lokasi</th>
            <th>Harga</th>
            <th>Stok Tiket</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php 
          $no = 1;
          $total_konser = mysqli_num_rows($result);
          if ($total_konser > 0): 
            mysqli_data_seek($result, 0); // Reset pointer
            while($row = mysqli_fetch_assoc($result)): 
              $stok_tiket = $row['jumlah_bed'] ?? 0;
              $status_stok = $stok_tiket > 10 ? 'baik' : ($stok_tiket > 0 ? 'sedikit' : 'habis');
              $today = date('Y-m-d');
              $konser_date = $row['langgal'];
              $status_tanggal = $konser_date >= $today ? 'aktif' : 'selesai';
          ?>
            <tr>
              <td><?= $no++ ?></td>
              <td>
                <strong><?= htmlspecialchars($row['name_konser']) ?></strong>
              </td>
              <td>
                <?= date('d M Y', strtotime($row['langgal'])) ?>
                <br>
                <small style="color: #7f8c8d;">
                  <?= date('H:i', strtotime($row['langgal'])) ?>
                </small>
              </td>
              <td><?= htmlspecialchars($row['lokasi']) ?></td>
              <td>
                <strong style="color: #e74c3c;">
                  Rp<?= number_format($row['langa'], 0, ',', '.') ?>
                </strong>
              </td>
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
              <td>
                <?php if ($status_tanggal == 'aktif'): ?>
                  <?php if ($status_stok == 'habis'): ?>
                    <span style="background: #e74c3c; color: white; padding: 5px 10px; border-radius: 15px; font-size: 12px; font-weight: bold;">HABIS</span>
                  <?php else: ?>
                    <span style="background: #27ae60; color: white; padding: 5px 10px; border-radius: 15px; font-size: 12px; font-weight: bold;">AKTIF</span>
                  <?php endif; ?>
                <?php else: ?>
                  <span style="background: #95a5a6; color: white; padding: 5px 10px; border-radius: 15px; font-size: 12px; font-weight: bold;">SELESAI</span>
                <?php endif; ?>
              </td>
              <td>
                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                  <a href="edit_konser.php?id=<?= $row['id'] ?>" 
                     class="btn" 
                     style="background: #3498db; padding: 8px 12px; font-size: 12px;">
                    ✏️ Edit
                  </a>
                  <a href="hapus_konser.php?id=<?= $row['id'] ?>" 
                     class="btn btn-danger" 
                     style="padding: 8px 12px; font-size: 12px;"
                     onclick="return confirm('Yakin hapus <?= htmlspecialchars($row['name_konser']) ?>?')">
                    🗑️ Hapus
                  </a>
                </div>
              </td>
            </tr>
          <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="8" style="text-align: center; padding: 40px;">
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

    <!-- Statistik Footer -->
    <?php if ($total_konser > 0): ?>
    <div style="margin-top: 25px; padding: 20px; background: #f8f9fa; border-radius: 10px;">
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px; text-align: center;">
        <div>
          <div style="font-size: 24px; font-weight: bold; color: #3498db;"><?= $total_konser ?></div>
          <div style="color: #7f8c8d; font-size: 14px;">Total Konser</div>
        </div>
        <div>
          <div style="font-size: 24px; font-weight: bold; color: #27ae60;">
            <?= mysqli_num_rows(mysqli_query($mysqli, "SELECT COUNT(*) as total FROM konser WHERE langgal >= CURDATE() AND jumlah_bed > 0")) ?>
          </div>
          <div style="color: #7f8c8d; font-size: 14px;">Konser Aktif</div>
        </div>
        <div>
          <div style="font-size: 24px; font-weight: bold; color: #e74c3c;">
            <?= mysqli_num_rows(mysqli_query($mysqli, "SELECT COUNT(*) as total FROM konser WHERE jumlah_bed = 0")) ?>
          </div>
          <div style="color: #7f8c8d; font-size: 14px;">Stok Habis</div>
        </div>
        <div>
          <div style="font-size: 24px; font-weight: bold; color: #95a5a6;">
            <?= mysqli_num_rows(mysqli_query($mysqli, "SELECT COUNT(*) as total FROM konser WHERE langgal < CURDATE()")) ?>
          </div>
          <div style="color: #7f8c8d; font-size: 14px;">Konser Selesai</div>
        </div>
      </div>
    </div>
    <?php endif; ?>
  </div>

  <script>
    // Konfirmasi sebelum menghapus
    document.addEventListener('DOMContentLoaded', function() {
      const deleteButtons = document.querySelectorAll('a[href*="hapus_konser"]');
      deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
          const konserName = this.closest('tr').querySelector('td:nth-child(2) strong').textContent;
          if (!confirm(`Yakin ingin menghapus konser "${konserName}"? Tindakan ini tidak dapat dibatalkan!`)) {
            e.preventDefault();
          }
        });
      });
    });
  </script>
</body>
</html>