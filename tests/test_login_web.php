<?php
require_once '../config/config.php';

$ten_dn = 'admin';
$mat_khau = 'admin123';

echo "Testing login for $ten_dn with $mat_khau<br>";

// Lấy thông tin tài khoản
$stmt = $conn->prepare("SELECT tai_khoan_id, mat_khau_hash, mat_khau_salt, vai_tro_id, kich_hoat FROM tai_khoans WHERE ten_dn = ?");
$stmt->bind_param("s", $ten_dn);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 1) {
    $user = $result->fetch_assoc();
    echo "User found: " . $user['tai_khoan_id'] . ", hash: " . $user['mat_khau_hash'] . "<br>";
    echo "kich_hoat: " . $user['kich_hoat'] . "<br>";
    
    if (password_verify($mat_khau, $user['mat_khau_hash'])) {
        echo "Password correct<br>";
    } else {
        echo "Password wrong<br>";
    }
} else {
    echo "User not found<br>";
}

$conn->close();
?>