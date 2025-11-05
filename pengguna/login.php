<?php
session_start();
require_once '../connection.php';

// Jika sudah login, redirect ke index
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $error = "Username dan password harus diisi!";
    } else {
        // Query untuk login user
        $query = "SELECT * FROM users WHERE username = ?";
        $stmt = $mysqli->prepare($query);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            
            // Verifikasi password (support both plain text dan hashed)
            $password_valid = false;
            
            // Cek jika password di-hash (bcrypt)
            if (password_verify($password, $user['password'])) {
                $password_valid = true;
            } 
            // Fallback: cek plain text (untuk backward compatibility)
            else if ($password === $user['password']) {
                $password_valid = true;
            }
            
            if ($password_valid) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
                $_SESSION['username'] = $user['username'];
                
                header("Location: index.php");
                exit();
            } else {
                $error = "Password salah!";
            }
        } else {
            $error = "Username tidak ditemukan!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Tiket Konser</title>
    <!-- Gunakan CSS khusus login -->
    <link rel="stylesheet" href="../assets/login.css">
    <!-- Atau jika pakai pengguna.css dengan class khusus: -->
    <!-- <link rel="stylesheet" href="../assets/pengguna.css"> -->
</head>
<body class="login-page"> <!-- Tambahkan class khusus -->
    <div class="login-container">
        <form class="login-form" method="POST" action="">
            <h1>🎵 Login</h1>
            <p>Masuk ke akun Anda untuk memesan tiket</p>
            
            <?php if (!empty($error)): ?>
                <div class="alert alert-error">❌ <?php echo $error; ?></div>
            <?php endif; ?>

            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" 
                       value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>" 
                       required placeholder="Masukkan username">
            </div>

            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" 
                       required placeholder="Masukkan password">
            </div>

            <button type="submit" class="btn btn-primary">🚪 Login</button>
            
            <div class="auth-link">
                Belum punya akun? <a href="register.php">Daftar di sini</a>
            </div>
            
            <div class="auth-link">
                <a href="../guest.php">← Kembali ke halaman konser</a>
            </div>
        </form>
    </div>
</body>
</html>