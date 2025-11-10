<?php
require_once '../config/config.php';

// Hàm để hash mật khẩu
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

// Xóa dữ liệu cũ
$conn->query("DELETE FROM admins");
$conn->query("DELETE FROM nha_tuyen_dungs");
$conn->query("DELETE FROM ung_viens");
$conn->query("DELETE FROM tai_khoans");

// Mật khẩu mẫu cho từng tài khoản
$passwords = [
    'admin' => '123',
    'company1' => '123',
    'candidate1' => '123'
];

// Chèn vai trò nếu chưa có (dựa trên file SQL)
$conn->query("INSERT IGNORE INTO vai_tros (vai_tro_id, ten_vai_tro) VALUES (1, 'admin')");
$conn->query("INSERT IGNORE INTO vai_tros (vai_tro_id, ten_vai_tro) VALUES (2, 'nha_tuyen_dung')");
$conn->query("INSERT IGNORE INTO vai_tros (vai_tro_id, ten_vai_tro) VALUES (3, 'ung_vien')");

// Chèn tài khoản admin
$hashedPassword = hashPassword($passwords['admin']);
$conn->query("INSERT INTO tai_khoans (ten_dn, mat_khau_hash, email, vai_tro_id) VALUES ('admin', '$hashedPassword', 'admin@example.com', 1)");
$adminId = $conn->insert_id;
$conn->query("INSERT INTO admins (tai_khoan_id, ho_ten) VALUES ($adminId, 'Quản trị viên')");

// Chèn tài khoản nhà tuyển dụng
$hashedPassword = hashPassword($passwords['company1']);
$conn->query("INSERT INTO tai_khoans (ten_dn, mat_khau_hash, email, vai_tro_id) VALUES ('company1', '$hashedPassword', 'company@example.com', 2)");
$companyId = $conn->insert_id;
$conn->query("INSERT INTO nha_tuyen_dungs (tai_khoan_id, ho_ten) VALUES ($companyId, 'Nhà tuyển dụng mẫu')");

// Chèn tài khoản ứng viên
$hashedPassword = hashPassword($passwords['candidate1']);
$conn->query("INSERT INTO tai_khoans (ten_dn, mat_khau_hash, email, vai_tro_id) VALUES ('candidate1', '$hashedPassword', 'candidate@example.com', 3)");
$candidateId = $conn->insert_id;
$conn->query("INSERT INTO ung_viens (tai_khoan_id, ho_ten) VALUES ($candidateId, 'Ứng viên mẫu')");

echo "Đã tạo thành công các tài khoản mẫu:<br>";
echo "- Admin: admin / 123<br>";
echo "- Nhà tuyển dụng: company1 / 123<br>";
echo "- Ứng viên: candidate1 / 123<br>";

$conn->close();
?>