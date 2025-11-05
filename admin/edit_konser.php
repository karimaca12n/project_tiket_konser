<?php
session_start();
include '../connection.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

$error = '';
$success = '';

// Ambil data konser yang akan diedit
$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: list_konser.php");
    exit();
}

// Ambil data konser - SESUAIKAN DENGAN STRUKTUR TABEL
$result = mysqli_query($mysqli, "SELECT * FROM konser WHERE id = '$id'");
$konser = mysqli_fetch_assoc($result);

if (!$konser) {
    header("Location: list_konser.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name_konser = trim($_POST['name_konser']);
    $lokasi = trim($_POST['lokasi']);
    $langgal = $_POST['langgal'];
    $langa = intval($_POST['langa']);
    $jumlah_bed = intval($_POST['jumlah_bed']);

    // Validasi
    if (empty($name_konser) || empty($lokasi) || empty($langgal) || empty($langa) || empty($jumlah_bed)) {
        $error = "Semua field harus diisi!";
    } elseif ($langa <= 0) {
        $error = "Harga harus lebih dari 0!";
    } elseif ($jumlah_bed <= 0) {
        $error = "Jumlah tiket harus lebih dari 0!";
    } else {
        // Update konser - SESUAIKAN DENGAN STRUKTUR TABEL
        $query = "UPDATE konser SET 
                  name_konser = '$name_konser', 
                  lokasi = '$lokasi', 
                  langgal = '$langgal', 
                  langa = $langa, 
                  jumlah_bed = $jumlah_bed 
                  WHERE id = $id";

        if (mysqli_query($mysqli, $query)) {
            $success = "Konser berhasil diupdate!";
            // Update data konser yang ditampilkan
            $konser = [
                'name_konser' => $name_konser,
                'lokasi' => $lokasi,
                'langgal' => $langgal,
                'langa' => $langa,
                'jumlah_bed' => $jumlah_bed
            ];
        } else {
            $error = "Gagal mengupdate konser: " . mysqli_error($mysqli);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Konser - TiketKonser</title>
  <link rel="stylesheet" href="../assets/admin.css">
</head>
<body>
  <div class="admin-container">
    <!-- Navigation -->
    <div class="admin-nav">
      <h1>🎵 Edit Konser</h1>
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

    <?php if ($error): ?>
      <div class="alert alert-error">
        ❌ <?= htmlspecialchars($error); ?>
      </div>
    <?php endif; ?>
    
    <?php if ($success): ?>
      <div class="alert alert-success">
        ✅ <?= htmlspecialchars($success); ?>
      </div>
    <?php endif; ?>

    <div class="data-table">
      <div style="padding: 20px; border-bottom: 2px solid #ecf0f1;">
        <h2 style="color: #2c3e50; margin: 0; font-size: 24px;">✏️ Edit Konser</h2>
        <p style="color: #7f8c8d; margin: 5px 0 0 0; font-size: 14px;">
          Ubah informasi konser yang sudah ada
        </p>
      </div>

      <div style="padding: 30px;">
        <form method="POST" action="">
          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px;">
            <div>
              <label style="display: block; margin-bottom: 8px; font-weight: bold; color: #2c3e50;">
                Nama Konser *
              </label>
              <input type="text" 
                     name="name_konser" 
                     value="<?= htmlspecialchars($konser['name_konser']) ?>" 
                     required
                     style="width: 100%; padding: 12px; border: 2px solid #bdc3c7; border-radius: 5px; font-size: 16px; transition: border-color 0.3s;"
                     onfocus="this.style.borderColor='#3498db'"
                     onblur="this.style.borderColor='#bdc3c7'">
            </div>

            <div>
              <label style="display: block; margin-bottom: 8px; font-weight: bold; color: #2c3e50;">
                Lokasi *
              </label>
              <input type="text" 
                     name="lokasi" 
                     value="<?= htmlspecialchars($konser['lokasi']) ?>" 
                     required
                     style="width: 100%; padding: 12px; border: 2px solid #bdc3c7; border-radius: 5px; font-size: 16px; transition: border-color 0.3s;"
                     onfocus="this.style.borderColor='#3498db'"
                     onblur="this.style.borderColor='#bdc3c7'">
            </div>
          </div>

          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px;">
            <div>
              <label style="display: block; margin-bottom: 8px; font-weight: bold; color: #2c3e50;">
                Tanggal Konser *
              </label>
              <input type="date" 
                     name="langgal" 
                     value="<?= $konser['langgal'] ?>" 
                     required
                     style="width: 100%; padding: 12px; border: 2px solid #bdc3c7; border-radius: 5px; font-size: 16px; transition: border-color 0.3s;"
                     onfocus="this.style.borderColor='#3498db'"
                     onblur="this.style.borderColor='#bdc3c7'">
            </div>

            <div>
              <label style="display: block; margin-bottom: 8px; font-weight: bold; color: #2c3e50;">
                Harga Tiket (Rp) *
              </label>
              <input type="number" 
                     name="langa" 
                     value="<?= $konser['langa'] ?>" 
                     min="1" 
                     required
                     style="width: 100%; padding: 12px; border: 2px solid #bdc3c7; border-radius: 5px; font-size: 16px; transition: border-color 0.3s;"
                     onfocus="this.style.borderColor='#3498db'"
                     onblur="this.style.borderColor='#bdc3c7'">
            </div>
          </div>

          <div style="margin-bottom: 30px;">
            <label style="display: block; margin-bottom: 8px; font-weight: bold; color: #2c3e50;">
              Jumlah Tiket Tersedia *
            </label>
            <input type="number" 
                   name="jumlah_bed" 
                   value="<?= $konser['jumlah_bed'] ?>" 
                   min="1" 
                   required
                   style="width: 100%; max-width: 300px; padding: 12px; border: 2px solid #bdc3c7; border-radius: 5px; font-size: 16px; transition: border-color 0.3s;"
                   onfocus="this.style.borderColor='#3498db'"
                   onblur="this.style.borderColor='#bdc3c7'">
            <small style="color: #7f8c8d; margin-top: 5px; display: block;">
              ⚠️ Perubahan stok tiket akan mempengaruhi ketersediaan untuk pemesanan baru
            </small>
          </div>

          <div style="display: flex; gap: 15px; margin-top: 30px;">
            <button type="submit" 
                    style="background: #27ae60; color: white; padding: 15px 30px; border: none; border-radius: 5px; font-size: 16px; font-weight: bold; cursor: pointer; transition: background 0.3s;"
                    onmouseover="this.style.background='#219a52'"
                    onmouseout="this.style.background='#27ae60'">
              💾 Update Konser
            </button>
            
            <a href="list_konser.php" 
               style="background: #95a5a6; color: white; padding: 15px 30px; border: none; border-radius: 5px; font-size: 16px; font-weight: bold; cursor: pointer; text-decoration: none; transition: background 0.3s; display: inline-block;"
               onmouseover="this.style.background='#7f8c8d'"
               onmouseout="this.style.background='#95a5a6'">
              📋 Kembali ke Daftar Konser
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

    <!-- Preview Info -->
    <div class="data-table" style="margin-top: 30px;">
      <div style="padding: 20px; border-bottom: 2px solid #ecf0f1;">
        <h2 style="color: #2c3e50; margin: 0; font-size: 24px;">👁️ Preview Konser</h2>
        <p style="color: #7f8c8d; margin: 5px 0 0 0; font-size: 14px;">
          Tampilan konser seperti yang akan dilihat pengguna
        </p>
      </div>
      <div style="padding: 30px;">
        <div style="background: #f8f9fa; border-radius: 10px; padding: 25px; border-left: 4px solid #3498db;">
          <h3 style="color: #2c3e50; margin: 0 0 15px 0; font-size: 20px;">
            <?= htmlspecialchars($konser['name_konser']) ?>
          </h3>
          
          <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
            <div>
              <strong style="color: #7f8c8d;">📅 Tanggal:</strong><br>
              <span style="color: #2c3e50;"><?= date('d M Y', strtotime($konser['langgal'])) ?></span>
            </div>
            
            <div>
              <strong style="color: #7f8c8d;">📍 Lokasi:</strong><br>
              <span style="color: #2c3e50;"><?= htmlspecialchars($konser['lokasi']) ?></span>
            </div>
            
            <div>
              <strong style="color: #7f8c8d;">💰 Harga:</strong><br>
              <span style="color: #e74c3c; font-weight: bold;">Rp<?= number_format($konser['langa'], 0, ',', '.') ?></span>
            </div>
            
            <div>
              <strong style="color: #7f8c8d;">🎫 Stok Tersedia:</strong><br>
              <span style="color: <?= $konser['jumlah_bed'] > 0 ? '#27ae60' : '#e74c3c' ?>; font-weight: bold;">
                <?= $konser['jumlah_bed'] ?> tiket
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
    // Real-time preview update
    document.addEventListener('DOMContentLoaded', function() {
      const formInputs = document.querySelectorAll('input[name]');
      
      formInputs.forEach(input => {
        input.addEventListener('input', function() {
          updatePreview();
        });
      });

      function updatePreview() {
        const name_konser = document.querySelector('input[name="name_konser"]').value;
        const langgal = document.querySelector('input[name="langgal"]').value;
        const lokasi = document.querySelector('input[name="lokasi"]').value;
        const langa = document.querySelector('input[name="langa"]').value;
        const jumlah_bed = document.querySelector('input[name="jumlah_bed"]').value;

        // Update preview section
        const previewElement = document.querySelector('.data-table:last-child h3');
        if (previewElement && name_konser) {
          previewElement.textContent = name_konser;
        }

        // You can add more preview updates here if needed
      }
    });
  </script>
</body>
</html>