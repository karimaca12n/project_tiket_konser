<?php
// reset_admin_password.php (temporary)
include('../connection.php');


$username = 'admin';
$new_plain_password = 'admin123';

// buat hash baru
$new_hash = password_hash($new_plain_password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("UPDATE admin SET password = ? WHERE username = ?");
$stmt->bind_param("ss", $new_hash, $username);

if ($stmt->execute()) {
    echo "Password untuk '$username' berhasil direset ke: $new_plain_password<br>";
    echo "Hash tersimpan: " . htmlspecialchars($new_hash);
} else {
    echo "Gagal: " . $stmt->error;
}
$stmt->close();
$conn->close();
?>
