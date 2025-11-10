<?php
require_once '../config/config.php';

// Test login cho từng vai trò
$test_accounts = [
    ['ten_dn' => 'admin', 'mat_khau' => '123', 'expected_role' => 1],
    ['ten_dn' => 'company1', 'mat_khau' => '123', 'expected_role' => 2],
    ['ten_dn' => 'candidate1', 'mat_khau' => '123', 'expected_role' => 3],
];

echo "<h2>Test Đăng nhập</h2>";

foreach ($test_accounts as $account) {
    echo "<h3>Test tài khoản: {$account['ten_dn']}</h3>";

    // Lấy thông tin tài khoản
    $stmt = $conn->prepare("SELECT tai_khoan_id, mat_khau_hash, vai_tro_id, kich_hoat FROM tai_khoans WHERE ten_dn = ?");
    $stmt->bind_param("s", $account['ten_dn']);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        echo "✓ Tìm thấy tài khoản<br>";
        echo "  - ID: {$user['tai_khoan_id']}<br>";
        echo "  - Vai trò: {$user['vai_tro_id']}<br>";
        echo "  - Kích hoạt: " . ($user['kich_hoat'] ? 'Có' : 'Không') . "<br>";

        if (!$user['kich_hoat']) {
            echo "✗ Tài khoản bị khóa<br>";
        } else {
            // Kiểm tra mật khẩu
            if (password_verify($account['mat_khau'], $user['mat_khau_hash'])) {
                echo "✓ Mật khẩu đúng<br>";
                if ($user['vai_tro_id'] == $account['expected_role']) {
                    echo "✓ Vai trò khớp<br>";
                    echo "<strong>✅ Đăng nhập thành công!</strong><br>";
                } else {
                    echo "✗ Vai trò không khớp (mong đợi: {$account['expected_role']}, thực tế: {$user['vai_tro_id']})<br>";
                }
            } else {
                echo "✗ Mật khẩu sai<br>";
            }
        }
    } else {
        echo "✗ Không tìm thấy tài khoản<br>";
    }

    echo "<br>";
    $stmt->close();
}

// Test lấy thông tin chi tiết cho từng vai trò
echo "<h2>Test Lấy Thông Tin Chi Tiết</h2>";

foreach ($test_accounts as $account) {
    echo "<h3>Thông tin {$account['ten_dn']}</h3>";

    $stmt = $conn->prepare("SELECT tai_khoan_id FROM tai_khoans WHERE ten_dn = ?");
    $stmt->bind_param("s", $account['ten_dn']);
    $stmt->execute();
    $user_id = $stmt->get_result()->fetch_assoc()['tai_khoan_id'];

    switch ($account['expected_role']) {
        case 1: // Admin
            $stmt = $conn->prepare("SELECT ho_ten FROM admins WHERE tai_khoan_id = ?");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $info = $stmt->get_result()->fetch_assoc();
            echo "Admin: " . ($info ? $info['ho_ten'] : 'Không tìm thấy') . "<br>";
            break;
        case 2: // Nhà tuyển dụng
            $stmt = $conn->prepare("SELECT n.ho_ten, c.ten_cong_ty FROM nha_tuyen_dungs n LEFT JOIN cong_tys c ON n.cong_ty_id = c.cong_ty_id WHERE n.tai_khoan_id = ?");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $info = $stmt->get_result()->fetch_assoc();
            echo "Nhà tuyển dụng: " . ($info ? $info['ho_ten'] . " (" . ($info['ten_cong_ty'] ?? 'Chưa có công ty') . ")" : 'Không tìm thấy') . "<br>";
            break;
        case 3: // Ứng viên
            $stmt = $conn->prepare("SELECT ho_ten FROM ung_viens WHERE tai_khoan_id = ?");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $info = $stmt->get_result()->fetch_assoc();
            echo "Ứng viên: " . ($info ? $info['ho_ten'] : 'Không tìm thấy') . "<br>";
            break;
    }

    echo "<br>";
}

$conn->close();
?>