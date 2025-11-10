<?php
// Cấu hình cơ sở dữ liệu cho kết nối MySQL với XAMPP
define('DB_HOST', 'localhost');
define('DB_PORT', 3307); // Port MySQL trong XAMPP
define('DB_USER', 'root'); // Người dùng MySQL mặc định của XAMPP
define('DB_PASS', ''); // Mật khẩu MySQL mặc định của XAMPP (trống)
define('DB_NAME', 'webtuyendungcuaha'); // Tên cơ sở dữ liệu từ file SQL

// Tắt báo cáo lỗi mysqli cho việc kết nối
mysqli_report(MYSQLI_REPORT_OFF);

// Tạo kết nối với cấu hình xác thực
$conn = mysqli_init();
if (!$conn) {
    die('mysqli_init failed');
}

// Thiết lập tùy chọn kết nối
$conn->options(MYSQLI_OPT_CONNECT_TIMEOUT, 5);

// Kết nối đến database
if (!$conn->real_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT)) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Đặt charset thành UTF-8 cho ký tự tiếng Việt
$conn->set_charset("utf8mb4");
?>