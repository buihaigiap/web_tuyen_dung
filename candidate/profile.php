<?php
session_start();
require_once '../config/config.php';

// Kiểm tra đăng nhập và vai trò ứng viên
if (!isset($_SESSION['user_id']) || $_SESSION['vai_tro'] != 3) {
    header("Location: ../auth/login.php");
    exit();
}

// Xử lý cập nhật hồ sơ
$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ho_ten = trim($_POST['ho_ten']);
    $ngay_sinh = $_POST['ngay_sinh'];
    $gioi_tinh = $_POST['gioi_tinh'];
    $noi_o = trim($_POST['noi_o']);
    $tieu_de_cv = trim($_POST['tieu_de_cv']);
    $gioi_thieu = trim($_POST['gioi_thieu']);

    $stmt = $conn->prepare("UPDATE ung_viens SET ho_ten = ?, ngay_sinh = ?, gioi_tinh = ?, noi_o = ?, tieu_de_cv = ?, gioi_thieu = ?, cap_nhat_luc = NOW() WHERE tai_khoan_id = ?");
    $stmt->bind_param("ssssssi", $ho_ten, $ngay_sinh, $gioi_tinh, $noi_o, $tieu_de_cv, $gioi_thieu, $_SESSION['user_id']);

    if ($stmt->execute()) {
        $message = '<div class="alert alert-success">Cập nhật hồ sơ thành công!</div>';
    } else {
        $message = '<div class="alert alert-danger">Lỗi cập nhật hồ sơ: ' . $conn->error . '</div>';
    }
    $stmt->close();
}

// Lấy thông tin hồ sơ hiện tại
$stmt = $conn->prepare("SELECT ho_ten, ngay_sinh, gioi_tinh, noi_o, tieu_de_cv, gioi_thieu FROM ung_viens WHERE tai_khoan_id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$profile = $result->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý hồ sơ - Ứng viên</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-success">
        <a class="navbar-brand" href="dashboard.php">Candidate Panel</a>
        <div class="navbar-nav ml-auto">
            <a class="nav-link" href="profile.php">Hồ sơ</a>
            <a class="nav-link" href="skills.php">Kỹ năng</a>
            <a class="nav-link" href="cv.php">CV</a>
            <a class="nav-link" href="../auth/logout.php">Đăng xuất</a>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Quản lý hồ sơ cá nhân</h2>

        <?php echo $message; ?>

        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5>Thông tin cá nhân</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="form-group">
                                <label>Họ và tên:</label>
                                <input type="text" name="ho_ten" class="form-control" value="<?php echo htmlspecialchars($profile['ho_ten'] ?? ''); ?>" required>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label>Ngày sinh:</label>
                                    <input type="date" name="ngay_sinh" class="form-control" value="<?php echo $profile['ngay_sinh'] ?? ''; ?>">
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Giới tính:</label>
                                    <select name="gioi_tinh" class="form-control">
                                        <option value="">Chọn giới tính</option>
                                        <option value="Nam" <?php echo ($profile['gioi_tinh'] == 'Nam') ? 'selected' : ''; ?>>Nam</option>
                                        <option value="Nữ" <?php echo ($profile['gioi_tinh'] == 'Nữ') ? 'selected' : ''; ?>>Nữ</option>
                                        <option value="Khác" <?php echo ($profile['gioi_tinh'] == 'Khác') ? 'selected' : ''; ?>>Khác</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Nơi ở:</label>
                                <input type="text" name="noi_o" class="form-control" value="<?php echo htmlspecialchars($profile['noi_o'] ?? ''); ?>" placeholder="Ví dụ: Hà Nội, Việt Nam">
                            </div>

                            <div class="form-group">
                                <label>Tiêu đề CV:</label>
                                <input type="text" name="tieu_de_cv" class="form-control" value="<?php echo htmlspecialchars($profile['tieu_de_cv'] ?? ''); ?>" placeholder="Ví dụ: Kỹ sư phần mềm Full-stack">
                            </div>

                            <div class="form-group">
                                <label>Giới thiệu bản thân:</label>
                                <textarea name="gioi_thieu" class="form-control" rows="5" placeholder="Mô tả về bản thân, kinh nghiệm, mục tiêu nghề nghiệp..."><?php echo htmlspecialchars($profile['gioi_thieu'] ?? ''); ?></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary">Cập nhật hồ sơ</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5>Menu nhanh</h5>
                    </div>
                    <div class="card-body">
                        <a href="skills.php" class="btn btn-outline-primary btn-block mb-2">Quản lý kỹ năng</a>
                        <a href="cv.php" class="btn btn-outline-success btn-block mb-2">Upload CV</a>
                        <a href="dashboard.php" class="btn btn-outline-secondary btn-block">Về Dashboard</a>
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-header">
                        <h5>Thống kê</h5>
                    </div>
                    <div class="card-body">
                        <?php
                        // Đếm số kỹ năng
                        $stmt = $conn->prepare("SELECT COUNT(*) as skill_count FROM ung_vien_kn WHERE ung_vien_id = (SELECT ung_vien_id FROM ung_viens WHERE tai_khoan_id = ?)");
                        $stmt->bind_param("i", $_SESSION['user_id']);
                        $stmt->execute();
                        $skill_count = $stmt->get_result()->fetch_assoc()['skill_count'];

                        // Đếm số CV
                        $stmt = $conn->prepare("SELECT COUNT(*) as cv_count FROM cvs WHERE ung_vien_id = (SELECT ung_vien_id FROM ung_viens WHERE tai_khoan_id = ?)");
                        $stmt->bind_param("i", $_SESSION['user_id']);
                        $stmt->execute();
                        $cv_count = $stmt->get_result()->fetch_assoc()['cv_count'];
                        ?>
                        <p>Kỹ năng: <strong><?php echo $skill_count; ?></strong></p>
                        <p>CV đã upload: <strong><?php echo $cv_count; ?></strong></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
    <script src="../js/main.js"></script>
</body>
</html>