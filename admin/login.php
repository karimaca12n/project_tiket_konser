<?php
session_start();
include '../connection.php';

if (isset($_SESSION['admin_logged_in'])) {
    header("Location: dashboard.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $error = "Username dan password harus diisi!";
    } else {
        // Cek admin - menggunakan username 'admin' dan password 'admin123'
        if ($username === 'admin' && $password === 'admin123') {
            // Set session admin - SESUAI DENGAN DASHBOARD
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username'] = 'admin';
            $_SESSION['admin_nama'] = 'Administrator';
            
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Username atau password salah!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TiketKonser - Admin Login</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #1a2a6c, #b21f1f, #fdbb2d);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .login-container {
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            width: 400px;
            padding: 30px;
            text-align: center;
        }
        
        .logo {
            color: #333;
            margin-bottom: 20px;
            font-size: 24px;
            font-weight: bold;
        }
        
        .login-form {
            display: flex;
            flex-direction: column;
        }
        
        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #333;
        }
        
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            transition: border 0.3s;
        }
        
        input[type="text"]:focus,
        input[type="password"]:focus {
            border-color: #1a2a6c;
            outline: none;
        }
        
        .login-btn {
            background: linear-gradient(to right, #1a2a6c, #b21f1f);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: transform 0.2s;
            font-weight: bold;
        }
        
        .login-btn:hover {
            transform: translateY(-2px);
        }
        
        .default-login {
            margin-top: 20px;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 5px;
            font-size: 14px;
            text-align: left;
        }
        
        .default-login h3 {
            margin-bottom: 10px;
            color: #333;
        }
        
        .admin-panel-info {
            margin-top: 20px;
            font-style: italic;
            color: #555;
        }
        
        .error-message {
            color: #b21f1f;
            margin-top: 10px;
            display: <?php echo !empty($error) ? 'block' : 'none'; ?>;
        }
        
        .loading {
            display: none;
            margin-top: 10px;
            color: #1a2a6c;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="logo">TiketKonser Admin Panel</div>
        <p class="admin-panel-info">Kelola konser dan pantau penjualan tiket</p>
        
        <form class="login-form" method="POST" action="">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Masukkan username" required 
                       value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Masukkan password" required>
            </div>
            
            <button type="submit" class="login-btn">Login</button>
            
            <?php if (!empty($error)): ?>
                <div class="error-message" id="errorMessage">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
        </form>
        
        <div class="default-login">
            <h3>Default Login:</h3>
            <p><strong>Username:</strong> admin</p>
            <p><strong>Password:</strong> admin123</p>
        </div>
    </div>

    <script>
        // Auto-focus pada input username saat halaman dimuat
        document.getElementById('username').focus();
        
        // Optional: Tambahkan efek loading jika diperlukan
        document.querySelector('.login-form').addEventListener('submit', function(e) {
            const loginBtn = this.querySelector('.login-btn');
            loginBtn.disabled = true;
            loginBtn.textContent = 'Loading...';
        });
    </script>
</body>
</html>