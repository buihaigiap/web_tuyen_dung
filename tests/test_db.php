<?php
require_once '../config/config.php';

if ($conn->connect_error) {
    echo "Kết nối thất bại: " . $conn->connect_error;
} else {
    echo "Kết nối thành công đến MySQL!";
    // Thực hiện truy vấn kiểm tra
    $result = $conn->query("SHOW TABLES");
    if ($result) {
        echo "<br>Các bảng trong cơ sở dữ liệu:<br>";
        while ($row = $result->fetch_array()) {
            echo $row[0] . "<br>";
        }
    }
}
$conn->close();
?>