<?php
session_start();

// Hapus session admin
unset($_SESSION['admin_logged_in']);
unset($_SESSION['admin_username']);

// Hancurkan session
session_destroy();

// Redirect ke halaman login admin
header("Location: login.php");
exit();
?>