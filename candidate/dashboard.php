<?php
session_start();
require_once '../config/config.php';

// Kiểm tra đăng nhập và vai trò ứng viên
if (!isset($_SESSION['user_id']) || $_SESSION['vai_tro'] != 3) {
    header("Location: ../auth/login.php");
    exit();
}

// Lấy thông tin ứng viên
$stmt = $conn->prepare("SELECT ho_ten, tieu_de_cv FROM ung_viens WHERE tai_khoan_id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$candidate = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Ứng viên - Hệ thống tuyển dụng</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-success">
        <a class="navbar-brand" href="#">Candidate Panel</a>
        <div class="navbar-nav ml-auto">
            <span class="navbar-text mr-3">Xin chào, <?php echo htmlspecialchars($candidate['ho_ten'] ?? 'Ứng viên'); ?></span>
            <a class="nav-link" href="../auth/logout.php">Đăng xuất</a>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Dashboard Ứng viên</h2>
        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Cập nhật hồ sơ</h5>
                        <p class="card-text">Hoàn thiện thông tin cá nhân và CV</p>
                        <a href="profile.php" class="btn btn-primary">Quản lý hồ sơ</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Quản lý kỹ năng</h5>
                        <p class="card-text">Thêm và cập nhật kỹ năng chuyên môn</p>
                        <a href="skills.php" class="btn btn-info">Quản lý kỹ năng</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Upload CV</h5>
                        <p class="card-text">Upload và quản lý các file CV của bạn</p>
                        <a href="cv.php" class="btn btn-success">Upload CV</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>