<?php
session_start();
require_once '../config/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ten_dn = trim($_POST['ten_dn']);
    $mat_khau = $_POST['mat_khau'];

    if (empty($ten_dn) || empty($mat_khau)) {
        $error = "Vui lòng nhập tên đăng nhập và mật khẩu";
    } else {
        // Lấy thông tin tài khoản
        $stmt = $conn->prepare("SELECT tai_khoan_id, mat_khau_hash, vai_tro_id, kich_hoat FROM tai_khoans WHERE ten_dn = ?");
        $stmt->bind_param("s", $ten_dn);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();

            if (!$user['kich_hoat']) {
                $error = "Tài khoản đã bị khóa";
            } else {
                // Kiểm tra mật khẩu
                if (password_verify($mat_khau, $user['mat_khau_hash'])) {
                    // Đăng nhập thành công
                    $_SESSION['user_id'] = $user['tai_khoan_id'];
                    $_SESSION['vai_tro'] = $user['vai_tro_id'];
                    
                    // Cập nhật thời gian đăng nhập cuối
                    $update_stmt = $conn->prepare("UPDATE tai_khoans SET dang_nhap_cuoi_luc = NOW() WHERE tai_khoan_id = ?");
                    $update_stmt->bind_param("i", $user['tai_khoan_id']);
                    $update_stmt->execute();

                    // Chuyển hướng theo vai trò
                    switch ($user['vai_tro_id']) {
                        case 1: // Admin
                            header("Location: ../admin/dashboard.php");
                            break;
                        case 2: // Nhà tuyển dụng
                            header("Location: ../company/dashboard.php");
                            break;
                        case 3: // Ứng viên
                            header("Location: ../candidate/dashboard.php");
                            break;
                        default:
                            $error = "Vai trò không hợp lệ";
                    }
                    exit();
                } else {
                    $error = "Mật khẩu không đúng";
                }
            }
        } else {
            $error = "Tên đăng nhập không tồn tại";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập - Hệ thống tuyển dụng</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="text-center">Đăng nhập</h3>
                    </div>
                    <div class="card-body">
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        <form method="POST">
                            <div class="form-group">
                                <label>Tên đăng nhập:</label>
                                <input type="text" name="ten_dn" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>Mật khẩu:</label>
                                <input type="password" name="mat_khau" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-primary btn-block">Đăng nhập</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>