<?php
session_start();
include '../connection.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'] ?? null;
if (!$id) {
    $_SESSION['error'] = "ID konser tidak valid!";
    header("Location: list_konser.php");
    exit();
}

// Ambil data konser untuk konfirmasi
$result = mysqli_query($mysqli, "SELECT * FROM konser WHERE id = '$id'");
$konser = mysqli_fetch_assoc($result);

if (!$konser) {
    $_SESSION['error'] = "Konser tidak ditemukan!";
    header("Location: list_konser.php");
    exit();
}

// Cek apakah ada pesanan terkait konser ini
$check_pesanan = mysqli_query($mysqli, "SELECT COUNT(*) as total FROM pemesanan WHERE konser_id = '$id'");
$pesanan_data = mysqli_fetch_assoc($check_pesanan);
$total_pesanan = $pesanan_data['total'];

// Proses penghapusan jika konfirmasi
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['confirm_delete'])) {
    
    if ($total_pesanan > 0) {
        // Jika ada pesanan, hapus pesanan terlebih dahulu
        mysqli_query($mysqli, "DELETE FROM pemesanan WHERE konser_id = '$id'");
    }
    
    // Hapus konser
    $delete_result = mysqli_query($mysqli, "DELETE FROM konser WHERE id = '$id'");
    
    if ($delete_result) {
        $_SESSION['success'] = "Konser '{$konser['name_konser']}' berhasil dihapus!" . 
                              ($total_pesanan > 0 ? " ($total_pesanan pesanan terkait juga dihapus)" : "");
        header("Location: list_konser.php");
        exit();
    } else {
        $_SESSION['error'] = "Gagal menghapus konser: " . mysqli_error($mysqli);
        header("Location: list_konser.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hapus Konser - TiketKonser</title>
  <link rel="stylesheet" href="../assets/admin.css">
</head>
<body>
  <div class="admin-container">
    <!-- Navigation -->
    <div class="admin-nav">
      <h1>🎵 Hapus Konser</h1>
      <ul>
        <li><a href="dashboard.php">🏠 Dashboard</a></li>
        <li><a href="list_konser.php">📋 Daftar Konser</a></li>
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

    <div class="data-table">
      <div style="padding: 20px; border-bottom: 2px solid #ecf0f1;">
        <h2 style="color: #2c3e50; margin: 0; font-size: 24px;">🗑️ Hapus Konser</h2>
        <p style="color: #7f8c8d; margin: 5px 0 0 0; font-size: 14px;">
          Konfirmasi penghapusan konser
        </p>
      </div>

      <div style="padding: 30px;">
        <!-- Warning Alert -->
        <div style="background: #fef5e7; border: 2px solid #f39c12; border-radius: 8px; padding: 20px; margin-bottom: 25px;">
          <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 15px;">
            <span style="font-size: 24px;">⚠️</span>
            <h3 style="color: #e74c3c; margin: 0; font-size: 20px;">PERINGATAN!</h3>
          </div>
          <p style="color: #e74c3c; margin: 0; font-weight: bold; line-height: 1.5;">
            Anda akan menghapus konser "<strong><?= htmlspecialchars($konser['name_konser']) ?></strong>". 
            Tindakan ini tidak dapat dibatalkan!
          </p>
        </div>

        <!-- Detail Konser yang Akan Dihapus -->
        <div style="background: #f8f9fa; border-radius: 8px; padding: 20px; margin-bottom: 25px;">
          <h4 style="color: #2c3e50; margin: 0 0 15px 0; font-size: 18px;">📋 Detail Konser</h4>
          
          <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
            <div>
              <strong style="color: #7f8c8d;">Nama Konser:</strong><br>
              <span style="color: #2c3e50; font-weight: bold;"><?= htmlspecialchars($konser['name_konser']) ?></span>
            </div>
            
            <div>
              <strong style="color: #7f8c8d;">Tanggal:</strong><br>
              <span style="color: #2c3e50;"><?= date('d M Y', strtotime($konser['langgal'])) ?></span>
            </div>
            
            <div>
              <strong style="color: #7f8c8d;">Lokasi:</strong><br>
              <span style="color: #2c3e50;"><?= htmlspecialchars($konser['lokasi']) ?></span>
            </div>
            
            <div>
              <strong style="color: #7f8c8d;">Harga:</strong><br>
              <span style="color: #e74c3c; font-weight: bold;">Rp<?= number_format($konser['langa'], 0, ',', '.') ?></span>
            </div>
          </div>

          <!-- Informasi Pesanan Terkait -->
          <?php if ($total_pesanan > 0): ?>
          <div style="margin-top: 15px; padding: 15px; background: #f8d7da; border-radius: 5px; border-left: 4px solid #e74c3c;">
            <strong style="color: #721c24;">⚠️ PERHATIAN:</strong>
            <p style="color: #721c24; margin: 5px 0 0 0;">
              Konser ini memiliki <strong><?= $total_pesanan ?> pesanan terkait</strong>. 
              Semua pesanan akan ikut terhapus!
            </p>
          </div>
          <?php else: ?>
          <div style="margin-top: 15px; padding: 15px; background: #d1ecf1; border-radius: 5px; border-left: 4px solid #17a2b8;">
            <p style="color: #0c5460; margin: 0;">
              ✅ Tidak ada pesanan terkait konser ini.
            </p>
          </div>
          <?php endif; ?>
        </div>

        <!-- Form Konfirmasi -->
        <form method="POST" action="">
          <div style="background: #fff3cd; border: 2px solid #ffc107; border-radius: 8px; padding: 20px; margin-bottom: 25px;">
            <h4 style="color: #856404; margin: 0 0 15px 0; font-size: 18px;">🔒 Konfirmasi Penghapusan</h4>
            <p style="color: #856404; margin: 0 0 15px 0;">
              Untuk menghapus konser ini, ketik <strong>"HAPUS"</strong> pada kolom di bawah:
            </p>
            
            <input type="text" 
                   name="confirm_text" 
                   placeholder="Ketik HAPUS di sini..." 
                   required
                   style="width: 100%; max-width: 300px; padding: 12px; border: 2px solid #ffc107; border-radius: 5px; font-size: 16px; text-align: center; font-weight: bold;"
                   oninput="checkConfirmation(this)">
          </div>

          <div style="display: flex; gap: 15px; margin-top: 30px;">
            <button type="submit" 
                    name="confirm_delete"
                    id="deleteButton"
                    disabled
                    style="background: #e74c3c; color: white; padding: 15px 30px; border: none; border-radius: 5px; font-size: 16px; font-weight: bold; cursor: not-allowed; opacity: 0.6; transition: all 0.3s;"
                    onmouseover="if(!this.disabled) this.style.background='#c0392b'"
                    onmouseout="if(!this.disabled) this.style.background='#e74c3c'">
              🗑️ Hapus Konser
            </button>
            
            <a href="list_konser.php" 
               style="background: #95a5a6; color: white; padding: 15px 30px; border: none; border-radius: 5px; font-size: 16px; font-weight: bold; cursor: pointer; text-decoration: none; transition: background 0.3s; display: inline-block;"
               onmouseover="this.style.background='#7f8c8d'"
               onmouseout="this.style.background='#95a5a6'">
              ❌ Batalkan
            </a>

            <a href="dashboard.php" 
               style="background: #3498db; color: white; padding: 15px 20px; border: none; border-radius: 5px; font-size: 16px; font-weight: bold; cursor: pointer; text-decoration: none; transition: background 0.3s; display: inline-block;"
               onmouseover="this.style.background='#2980b9'"
               onmouseout="this.style.background='#3498db'">
              🏠 Kembali ke Dashboard
            </a>
          </div>
        </form>
      </div>
    </div>

    <!-- Informasi Tambahan -->
    <div class="data-table" style="margin-top: 30px;">
      <div style="padding: 20px; border-bottom: 2px solid #ecf0f1;">
        <h2 style="color: #2c3e50; margin: 0; font-size: 24px;">ℹ️ Informasi</h2>
        <p style="color: #7f8c8d; margin: 5px 0 0 0; font-size: 14px;">
          Yang perlu Anda ketahui tentang penghapusan konser
        </p>
      </div>
      <div style="padding: 30px;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
          <div style="background: #e8f4f8; padding: 15px; border-radius: 8px; border-left: 4px solid #3498db;">
            <strong style="color: #2c3e50;">📊 Data yang Dihapus</strong>
            <ul style="color: #2c3e50; margin: 10px 0 0 0; padding-left: 20px;">
              <li>Informasi konser</li>
              <li>Stok tiket</li>
              <li>Semua pesanan terkait</li>
            </ul>
          </div>
          
          <div style="background: #fff3cd; padding: 15px; border-radius: 8px; border-left: 4px solid #f39c12;">
            <strong style="color: #856404;">⚠️ Tidak Dapat Dibatalkan</strong>
            <p style="color: #856404; margin: 10px 0 0 0;">
              Setelah dihapus, data tidak dapat dikembalikan. Pastikan ini adalah tindakan yang benar.
            </p>
          </div>
          
          <div style="background: #f8d7da; padding: 15px; border-radius: 8px; border-left: 4px solid #e74c3c;">
            <strong style="color: #721c24;">👥 Dampak ke Pengguna</strong>
            <p style="color: #721c24; margin: 10px 0 0 0;">
              Pengguna tidak akan bisa melihat atau memesan konser ini lagi.
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
    function checkConfirmation(input) {
      const deleteButton = document.getElementById('deleteButton');
      const confirmText = input.value.trim().toUpperCase();
      
      if (confirmText === 'HAPUS') {
        deleteButton.disabled = false;
        deleteButton.style.opacity = '1';
        deleteButton.style.cursor = 'pointer';
        input.style.borderColor = '#27ae60';
        input.style.backgroundColor = '#d4edda';
      } else {
        deleteButton.disabled = true;
        deleteButton.style.opacity = '0.6';
        deleteButton.style.cursor = 'not-allowed';
        input.style.borderColor = '#ffc107';
        input.style.backgroundColor = '';
      }
    }

    // Prevent form submission with Enter key
    document.addEventListener('DOMContentLoaded', function() {
      document.querySelector('form').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
          e.preventDefault();
        }
      });
    });
  </script>
</body>
</html>