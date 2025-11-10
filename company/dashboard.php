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
    SELECT n.nha_td_id, n.ho_ten, n.cong_ty_id, c.ten_cong_ty
    FROM nha_tuyen_dungs n
    LEFT JOIN cong_tys c ON n.cong_ty_id = c.cong_ty_id
    WHERE n.tai_khoan_id = ?
");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$recruiter_data = $stmt->get_result()->fetch_assoc();
$nha_td_id = $recruiter_data['nha_td_id'];
$cong_ty_id = $recruiter_data['cong_ty_id'];
$ten_cong_ty = $recruiter_data['ten_cong_ty'];

// Thống kê tổng quan
$stats = [
    'total_jobs' => 0,
    'active_jobs' => 0,
    'total_applications' => 0,
    'new_applications' => 0
];

if ($cong_ty_id) {
    // Tổng số tin tuyển dụng
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM tin_td WHERE cong_ty_id = ?");
    $stmt->bind_param("i", $cong_ty_id);
    $stmt->execute();
    $stats['total_jobs'] = $stmt->get_result()->fetch_assoc()['total'];

    // Số tin đang active
    $stmt = $conn->prepare("SELECT COUNT(*) as active FROM tin_td WHERE cong_ty_id = ? AND trang_thai = 'active'");
    $stmt->bind_param("i", $cong_ty_id);
    $stmt->execute();
    $stats['active_jobs'] = $stmt->get_result()->fetch_assoc()['active'];

    // Tổng số đơn ứng tuyển
    $stmt = $conn->prepare("
        SELECT COUNT(*) as total_apps
        FROM ung_tuyens ut
        JOIN tin_td t ON ut.tin_td_id = t.tin_td_id
        WHERE t.cong_ty_id = ?
    ");
    $stmt->bind_param("i", $cong_ty_id);
    $stmt->execute();
    $stats['total_applications'] = $stmt->get_result()->fetch_assoc()['total_apps'];

    // Số đơn ứng tuyển mới (7 ngày gần nhất)
    $stmt = $conn->prepare("
        SELECT COUNT(*) as new_apps
        FROM ung_tuyens ut
        JOIN tin_td t ON ut.tin_td_id = t.tin_td_id
        WHERE t.cong_ty_id = ? AND ut.ngay_ung_tuyen >= DATE_SUB(NOW(), INTERVAL 7 DAY)
    ");
    $stmt->bind_param("i", $cong_ty_id);
    $stmt->execute();
    $stats['new_applications'] = $stmt->get_result()->fetch_assoc()['new_apps'];
}

// Tin tuyển dụng gần đây
$recent_jobs = [];
if ($cong_ty_id) {
    $stmt = $conn->prepare("
        SELECT tin_td_id, tieu_de, trang_thai, ngay_dang, han_nop
        FROM tin_td
        WHERE cong_ty_id = ?
        ORDER BY ngay_dang DESC
        LIMIT 5
    ");
    $stmt->bind_param("i", $cong_ty_id);
    $stmt->execute();
    $recent_jobs = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

// Đơn ứng tuyển gần đây
$recent_applications = [];
if ($cong_ty_id) {
    $stmt = $conn->prepare("
        SELECT ut.ung_tuyen_id, ut.ngay_ung_tuyen, t.tieu_de,
               uv.ho_ten as ung_vien_ten, ut.trang_thai
        FROM ung_tuyens ut
        JOIN tin_td t ON ut.tin_td_id = t.tin_td_id
        JOIN ung_viens uv ON ut.ung_vien_id = uv.ung_vien_id
        WHERE t.cong_ty_id = ?
        ORDER BY ut.ngay_ung_tuyen DESC
        LIMIT 5
    ");
    $stmt->bind_param("i", $cong_ty_id);
    $stmt->execute();
    $recent_applications = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - <?php echo htmlspecialchars($ten_cong_ty ?? 'Công ty'); ?></title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="../css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <a class="navbar-brand" href="dashboard.php">
            <i class="fas fa-building"></i> Company Panel
        </a>
        <div class="navbar-nav ml-auto">
            <a class="nav-link active" href="dashboard.php">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a class="nav-link" href="profile.php">
                <i class="fas fa-user"></i> Công ty
            </a>
            <a class="nav-link" href="jobs.php">
                <i class="fas fa-briefcase"></i> Tin tuyển dụng
            </a>
            <a class="nav-link" href="../auth/logout.php">
                <i class="fas fa-sign-out-alt"></i> Đăng xuất
            </a>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row mb-4">
            <div class="col-md-12">
                <h2>Chào mừng, <?php echo htmlspecialchars($recruiter_data['ho_ten']); ?>!</h2>
                <p class="text-muted">
                    <?php echo $ten_cong_ty ? 'Quản lý công ty: ' . htmlspecialchars($ten_cong_ty) : 'Vui lòng cập nhật thông tin công ty'; ?>
                </p>
            </div>
        </div>

        <!-- Thống kê tổng quan -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5 class="card-title"><?php echo $stats['total_jobs']; ?></h5>
                                <p class="card-text">Tổng tin tuyển dụng</p>
                            </div>
                            <i class="fas fa-briefcase fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5 class="card-title"><?php echo $stats['active_jobs']; ?></h5>
                                <p class="card-text">Tin đang tuyển</p>
                            </div>
                            <i class="fas fa-play-circle fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5 class="card-title"><?php echo $stats['total_applications']; ?></h5>
                                <p class="card-text">Tổng đơn ứng tuyển</p>
                            </div>
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5 class="card-title"><?php echo $stats['new_applications']; ?></h5>
                                <p class="card-text">Đơn mới (7 ngày)</p>
                            </div>
                            <i class="fas fa-clock fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Tin tuyển dụng gần đây -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Tin tuyển dụng gần đây</h5>
                        <a href="jobs.php" class="btn btn-sm btn-outline-primary">Xem tất cả</a>
                    </div>
                    <div class="card-body">
                        <?php if (empty($recent_jobs)): ?>
                            <p class="text-muted">Chưa có tin tuyển dụng nào.</p>
                            <a href="jobs.php" class="btn btn-primary">Đăng tin đầu tiên</a>
                        <?php else: ?>
                            <div class="list-group list-group-flush">
                                <?php foreach ($recent_jobs as $job): ?>
                                    <div class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1"><?php echo htmlspecialchars($job['tieu_de']); ?></h6>
                                            <small class="text-muted">
                                                Đăng: <?php echo date('d/m/Y', strtotime($job['ngay_dang'])); ?> |
                                                Hạn: <?php echo date('d/m/Y', strtotime($job['han_nop'])); ?>
                                            </small>
                                        </div>
                                        <span class="badge badge-<?php
                                            echo $job['trang_thai'] == 'active' ? 'success' :
                                                 ($job['trang_thai'] == 'inactive' ? 'warning' : 'secondary');
                                        ?>">
                                            <?php
                                            echo $job['trang_thai'] == 'active' ? 'Đang tuyển' :
                                                 ($job['trang_thai'] == 'inactive' ? 'Tạm dừng' : 'Đã hết hạn');
                                            ?>
                                        </span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Đơn ứng tuyển gần đây -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Đơn ứng tuyển gần đây</h5>
                        <a href="#" class="btn btn-sm btn-outline-primary">Xem tất cả</a>
                    </div>
                    <div class="card-body">
                        <?php if (empty($recent_applications)): ?>
                            <p class="text-muted">Chưa có đơn ứng tuyển nào.</p>
                        <?php else: ?>
                            <div class="list-group list-group-flush">
                                <?php foreach ($recent_applications as $app): ?>
                                    <div class="list-group-item">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <h6 class="mb-1"><?php echo htmlspecialchars($app['ung_vien_ten']); ?></h6>
                                                <p class="mb-1 small"><?php echo htmlspecialchars($app['tieu_de']); ?></p>
                                                <small class="text-muted">
                                                    Ứng tuyển: <?php echo date('d/m/Y', strtotime($app['ngay_ung_tuyen'])); ?>
                                                </small>
                                            </div>
                                            <span class="badge badge-<?php
                                                echo $app['trang_thai'] == 'pending' ? 'warning' :
                                                     ($app['trang_thai'] == 'approved' ? 'success' :
                                                      ($app['trang_thai'] == 'rejected' ? 'danger' : 'secondary'));
                                            ?>">
                                                <?php
                                                echo $app['trang_thai'] == 'pending' ? 'Chờ duyệt' :
                                                     ($app['trang_thai'] == 'approved' ? 'Đã duyệt' :
                                                      ($app['trang_thai'] == 'rejected' ? 'Từ chối' : 'Chưa xem'));
                                                ?>
                                            </span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Menu nhanh -->
        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Menu nhanh</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 text-center">
                                <a href="profile.php" class="btn btn-outline-primary btn-block mb-2">
                                    <i class="fas fa-building fa-2x d-block mb-2"></i>
                                    Cập nhật công ty
                                </a>
                            </div>
                            <div class="col-md-3 text-center">
                                <a href="jobs.php" class="btn btn-outline-success btn-block mb-2">
                                    <i class="fas fa-plus-circle fa-2x d-block mb-2"></i>
                                    Đăng tin mới
                                </a>
                            </div>
                            <div class="col-md-3 text-center">
                                <a href="jobs.php" class="btn btn-outline-info btn-block mb-2">
                                    <i class="fas fa-list fa-2x d-block mb-2"></i>
                                    Quản lý tin
                                </a>
                            </div>
                            <div class="col-md-3 text-center">
                                <a href="#" class="btn btn-outline-warning btn-block mb-2">
                                    <i class="fas fa-users fa-2x d-block mb-2"></i>
                                    Xem ứng viên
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