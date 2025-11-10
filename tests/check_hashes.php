<?php
require_once '../config/config.php';

$result = $conn->query("SELECT ten_dn, mat_khau_hash FROM tai_khoans");
while ($row = $result->fetch_assoc()) {
    echo $row['ten_dn'] . ": " . $row['mat_khau_hash'] . "<br>";
}

$conn->close();
?>