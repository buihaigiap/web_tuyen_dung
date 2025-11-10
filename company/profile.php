<?php
session_start();
require_once '../config/config.php';

// Kiểm tra đăng nhập và vai trò nhà tuyển dụng
if (!isset($_SESSION['user_id']) || $_SESSION['vai_tro'] != 2) {
    header("Location: ../auth/login.php");
    exit();
}

// Lấy thông tin nhà tuyển dụng và công ty
$stmt = $conn->prepare("
    SELECT n.nha_td_id, n.ho_ten, n.chuc_danh, n.email_cong_viec, n.cong_ty_id,
           c.ten_cong_ty, c.ma_so_thue, c.website, c.nganh_nghe, c.quy_mo,
           c.logo_url, c.bia_url, c.gioi_thieu, c.dia_chi_tru_so
    FROM nha_tuyen_dungs n
    LEFT JOIN cong_tys c ON n.cong_ty_id = c.cong_ty_id
    WHERE n.tai_khoan_id = ?
");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$recruiter_data = $stmt->get_result()->fetch_assoc();
$nha_td_id = $recruiter_data['nha_td_id'];
$cong_ty_id = $recruiter_data['cong_ty_id'];

// Xử lý cập nhật thông tin công ty
$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update_company'])) {
        $ten_cong_ty = trim($_POST['ten_cong_ty']);
        $ma_so_thue = trim($_POST['ma_so_thue']);
        $website = trim($_POST['website']);
        $nganh_nghe = trim($_POST['nganh_nghe']);
        $quy_mo = trim($_POST['quy_mo']);
        $dia_chi_tru_so = trim($_POST['dia_chi_tru_so']);
        $gioi_thieu = trim($_POST['gioi_thieu']);

        if ($cong_ty_id) {
            // Cập nhật công ty hiện tại
            $stmt = $conn->prepare("
                UPDATE cong_tys SET
                ten_cong_ty = ?, ma_so_thue = ?, website = ?, nganh_nghe = ?,
                quy_mo = ?, dia_chi_tru_so = ?, gioi_thieu = ?, cap_nhat_luc = NOW()
                WHERE cong_ty_id = ?
            ");
            $stmt->bind_param("sssssssi", $ten_cong_ty, $ma_so_thue, $website, $nganh_nghe, $quy_mo, $dia_chi_tru_so, $gioi_thieu, $cong_ty_id);
        } else {
            // Tạo công ty mới
            $stmt = $conn->prepare("
                INSERT INTO cong_tys (ten_cong_ty, ma_so_thue, website, nganh_nghe, quy_mo, dia_chi_tru_so, gioi_thieu)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->bind_param("sssssss", $ten_cong_ty, $ma_so_thue, $website, $nganh_nghe, $quy_mo, $dia_chi_tru_so, $gioi_thieu);

            if ($stmt->execute()) {
                $cong_ty_id = $conn->insert_id;
                // Liên kết công ty với nhà tuyển dụng
                $link_stmt = $conn->prepare("UPDATE nha_tuyen_dungs SET cong_ty_id = ? WHERE nha_td_id = ?");
                $link_stmt->bind_param("ii", $cong_ty_id, $nha_td_id);
                $link_stmt->execute();
            }
        }

        if ($stmt->execute()) {
            $message = '<div class="alert alert-success">Cập nhật thông tin công ty thành công!</div>';
            // Refresh data
            header("Location: profile.php");
            exit();
        } else {
            $message = '<div class="alert alert-danger">Lỗi cập nhật: ' . $conn->error . '</div>';
        }
    } elseif (isset($_POST['update_recruiter'])) {
        $ho_ten = trim($_POST['ho_ten']);
        $chuc_danh = trim($_POST['chuc_danh']);
        $email_cong_viec = trim($_POST['email_cong_viec']);

        $stmt = $conn->prepare("
            UPDATE nha_tuyen_dungs SET
            ho_ten = ?, chuc_danh = ?, email_cong_viec = ?, cap_nhat_luc = NOW()
            WHERE nha_td_id = ?
        ");
        $stmt->bind_param("sssi", $ho_ten, $chuc_danh, $email_cong_viec, $nha_td_id);

        if ($stmt->execute()) {
            $message = '<div class="alert alert-success">Cập nhật thông tin cá nhân thành công!</div>';
            // Refresh data
            header("Location: profile.php");
            exit();
        } else {
            $message = '<div class="alert alert-danger">Lỗi cập nhật: ' . $conn->error . '</div>';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý công ty - Nhà tuyển dụng</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <a class="navbar-brand" href="dashboard.php">Company Panel</a>
        <div class="navbar-nav ml-auto">
            <a class="nav-link" href="profile.php">Công ty</a>
            <a class="nav-link" href="jobs.php">Tin tuyển dụng</a>
            <a class="nav-link" href="../auth/logout.php">Đăng xuất</a>
        </div>
    </nav>

    <div class="container mt-4">
        <h2>Quản lý thông tin công ty</h2>

        <?php echo $message; ?>

        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5>Thông tin cá nhân</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="form-group">
                                <label>Họ và tên:</label>
                                <input type="text" name="ho_ten" class="form-control" value="<?php echo htmlspecialchars($recruiter_data['ho_ten'] ?? ''); ?>" required>
                            </div>

                            <div class="form-group">
                                <label>Chức danh:</label>
                                <input type="text" name="chuc_danh" class="form-control" value="<?php echo htmlspecialchars($recruiter_data['chuc_danh'] ?? ''); ?>" placeholder="Ví dụ: HR Manager">
                            </div>

                            <div class="form-group">
                                <label>Email công việc:</label>
                                <input type="email" name="email_cong_viec" class="form-control" value="<?php echo htmlspecialchars($recruiter_data['email_cong_viec'] ?? ''); ?>">
                            </div>

                            <button type="submit" name="update_recruiter" class="btn btn-primary">Cập nhật thông tin cá nhân</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5>Thông tin công ty</h5>
                        <?php if (!$cong_ty_id): ?>
                            <small class="text-muted">Chưa có thông tin công ty</small>
                        <?php endif; ?>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="form-group">
                                <label>Tên công ty:</label>
                                <input type="text" name="ten_cong_ty" class="form-control" value="<?php echo htmlspecialchars($recruiter_data['ten_cong_ty'] ?? ''); ?>" required>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label>Mã số thuế:</label>
                                    <input type="text" name="ma_so_thue" class="form-control" value="<?php echo htmlspecialchars($recruiter_data['ma_so_thue'] ?? ''); ?>">
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Quy mô:</label>
                                    <select name="quy_mo" class="form-control">
                                        <option value="">Chọn quy mô</option>
                                        <option value="1-10" <?php echo ($recruiter_data['quy_mo'] == '1-10') ? 'selected' : ''; ?>>1-10 nhân viên</option>
                                        <option value="11-50" <?php echo ($recruiter_data['quy_mo'] == '11-50') ? 'selected' : ''; ?>>11-50 nhân viên</option>
                                        <option value="51-200" <?php echo ($recruiter_data['quy_mo'] == '51-200') ? 'selected' : ''; ?>>51-200 nhân viên</option>
                                        <option value="201-500" <?php echo ($recruiter_data['quy_mo'] == '201-500') ? 'selected' : ''; ?>>201-500 nhân viên</option>
                                        <option value="500+" <?php echo ($recruiter_data['quy_mo'] == '500+') ? 'selected' : ''; ?>>500+ nhân viên</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Website:</label>
                                <input type="url" name="website" class="form-control" value="<?php echo htmlspecialchars($recruiter_data['website'] ?? ''); ?>" placeholder="https://example.com">
                            </div>

                            <div class="form-group">
                                <label>Ngành nghề:</label>
                                <input type="text" name="nganh_nghe" class="form-control" value="<?php echo htmlspecialchars($recruiter_data['nganh_nghe'] ?? ''); ?>" placeholder="Ví dụ: Công nghệ thông tin">
                            </div>

                            <div class="form-group">
                                <label>Địa chỉ trụ sở:</label>
                                <textarea name="dia_chi_tru_so" class="form-control" rows="2" placeholder="Địa chỉ đầy đủ của công ty"><?php echo htmlspecialchars($recruiter_data['dia_chi_tru_so'] ?? ''); ?></textarea>
                            </div>

                            <div class="form-group">
                                <label>Giới thiệu công ty:</label>
                                <textarea name="gioi_thieu" class="form-control" rows="4" placeholder="Mô tả về công ty, văn hóa, lợi ích..."><?php echo htmlspecialchars($recruiter_data['gioi_thieu'] ?? ''); ?></textarea>
                            </div>

                            <button type="submit" name="update_company" class="btn btn-success">
                                <?php echo $cong_ty_id ? 'Cập nhật công ty' : 'Tạo công ty mới'; ?>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Menu nhanh</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <a href="jobs.php" class="btn btn-outline-primary btn-block">
                                    <i class="fas fa-plus-circle"></i><br>Đăng tin mới
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="jobs.php" class="btn btn-outline-info btn-block">
                                    <i class="fas fa-list"></i><br>Quản lý tin
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="dashboard.php" class="btn btn-outline-secondary btn-block">
                                    <i class="fas fa-tachometer-alt"></i><br>Dashboard
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="../auth/logout.php" class="btn btn-outline-danger btn-block">
                                    <i class="fas fa-sign-out-alt"></i><br>Đăng xuất
                                </a>
                            </div>
                        </div>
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