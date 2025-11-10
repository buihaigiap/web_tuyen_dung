<?php
require_once '../config/config.php';

$test_passwords = [
    'admin' => 'admin123',
    'company1' => 'company123',
    'candidate1' => 'candidate123'
];

foreach ($test_passwords as $user => $pass) {
    $stmt = $conn->prepare("SELECT mat_khau_hash FROM tai_khoans WHERE ten_dn = ?");
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $hash = $row['mat_khau_hash'];
    
    if (password_verify($pass, $hash)) {
        echo "$user: OK<br>";
    } else {
        echo "$user: FAIL<br>";
    }
}

$conn->close();
?>