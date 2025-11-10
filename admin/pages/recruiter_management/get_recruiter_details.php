<?php
require_once '../../config/config.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['admin_id'])) {
    http_response_code(403);
    echo 'Unauthorized';
    exit();
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    http_response_code(400);
    echo 'Invalid recruiter ID';
    exit();
}

$recruiter_id = (int)$_GET['id'];

try {
    // Get recruiter details with company info
    $stmt = $pdo->prepare("
        SELECT nt.*, c.ten_cong_ty, c.logo as company_logo, c.dia_chi as company_address,
               c.website as company_website
        FROM nha_tuyen_dungs nt
        LEFT JOIN cong_tys c ON nt.cong_ty_id = c.cong_ty_id
        WHERE nt.recruiter_id = ?
    ");
    $stmt->execute([$recruiter_id]);
    $recruiter = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$recruiter) {
        http_response_code(404);
        echo 'Recruiter not found';
        exit();
    }

    // Get recruiter's job statistics
    $stmt = $pdo->prepare("
        SELECT COUNT(*) as total_jobs,
               COUNT(CASE WHEN trang_thai = 'active' THEN 1 END) as active_jobs,
               COUNT(CASE WHEN trang_thai = 'inactive' THEN 1 END) as inactive_jobs,
               COUNT(CASE WHEN trang_thai = 'pending' THEN 1 END) as pending_jobs
        FROM tin_td
        WHERE recruiter_id = ?
    ");
    $stmt->execute([$recruiter_id]);
    $job_stats = $stmt->fetch(PDO::FETCH_ASSOC);

    // Get recent applications for recruiter's jobs
    $stmt = $pdo->prepare("
        SELECT COUNT(ut.ung_tuyen_id) as total_applications,
               COUNT(CASE WHEN ut.trang_thai = 'pending' THEN 1 END) as pending_applications,
               COUNT(CASE WHEN ut.trang_thai = 'approved' THEN 1 END) as approved_applications,
               COUNT(CASE WHEN ut.trang_thai = 'rejected' THEN 1 END) as rejected_applications
        FROM ung_tuyens ut
        INNER JOIN tin_td t ON ut.tin_id = t.tin_id
        WHERE t.recruiter_id = ?
    ");
    $stmt->execute([$recruiter_id]);
    $application_stats = $stmt->fetch(PDO::FETCH_ASSOC);

    // Get recent jobs
    $stmt = $pdo->prepare("
        SELECT tin_id, tieu_de, luong, dia_diem, ngay_tao, trang_thai
        FROM tin_td
        WHERE recruiter_id = ?
        ORDER BY ngay_tao DESC
        LIMIT 5
    ");
    $stmt->execute([$recruiter_id]);
    $recent_jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    http_response_code(500);
    echo 'Database error: ' . $e->getMessage();
    exit();
}
?>

<div class="row">
    <div class="col-md-4">
        <!-- Company Info -->
        <?php if ($recruiter['cong_ty_id']): ?>
            <div class="card mb-3">
                <div class="card-header">
                    <h6 class="mb-0">Công ty</h6>
                </div>
                <div class="card-body text-center">
                    <?php if ($recruiter['company_logo']): ?>
                        <img src="../../../<?php echo htmlspecialchars($recruiter['company_logo']); ?>"
                             alt="Logo" class="img-fluid mb-2" style="max-height: 80px;">
                    <?php endif; ?>
                    <h6><?php echo htmlspecialchars($recruiter['ten_cong_ty']); ?></h6>
                    <?php if ($recruiter['company_address']): ?>
                        <small class="text-muted d-block">
                            <i class="fa-solid fa-map-marker-alt"></i> <?php echo htmlspecialchars($recruiter['company_address']); ?>
                        </small>
                    <?php endif; ?>
                    <?php if ($recruiter['company_website']): ?>
                        <small class="text-muted d-block">
                            <a href="<?php echo htmlspecialchars($recruiter['company_website']); ?>" target="_blank">
                                <i class="fa-solid fa-globe"></i> Website
                            </a>
                        </small>
                    <?php endif; ?>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-warning">
                <i class="fa-solid fa-exclamation-triangle"></i>
                Chưa liên kết với công ty nào
            </div>
        <?php endif; ?>
    </div>

    <div class="col-md-8">
        <!-- Recruiter Info -->
        <h4><?php echo htmlspecialchars($recruiter['ten']); ?></h4>

        <div class="row mb-3">
            <div class="col-sm-6">
                <strong>Email:</strong><br>
                <?php echo htmlspecialchars($recruiter['email']); ?>
            </div>
            <div class="col-sm-6">
                <strong>Số điện thoại:</strong><br>
                <?php echo htmlspecialchars($recruiter['so_dien_thoai'] ?? 'Chưa cập nhật'); ?>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-sm-6">
                <strong>Chức vụ:</strong><br>
                <?php echo htmlspecialchars($recruiter['chuc_vu'] ?? 'Chưa cập nhật'); ?>
            </div>
            <div class="col-sm-6">
                <strong>Trạng thái:</strong><br>
                <?php if ($recruiter['xoa_luc']): ?>
                    <span class="badge bg-danger">Đã xóa</span>
                <?php elseif ($recruiter['trang_thai'] === 'locked'): ?>
                    <span class="badge bg-warning">Đã khóa</span>
                <?php elseif ($recruiter['trang_thai'] === 'active'): ?>
                    <span class="badge bg-success">Hoạt động</span>
                <?php else: ?>
                    <span class="badge bg-secondary">Không xác định</span>
                <?php endif; ?>
            </div>
        </div>

        <div class="mb-3">
            <strong>Ngày tạo tài khoản:</strong><br>
            <?php echo date('d/m/Y H:i', strtotime($recruiter['ngay_tao'])); ?>
        </div>

        <?php if ($recruiter['ngay_cap_nhat']): ?>
            <div class="mb-3">
                <strong>Cập nhật lần cuối:</strong><br>
                <?php echo date('d/m/Y H:i', strtotime($recruiter['ngay_cap_nhat'])); ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<hr>

<!-- Statistics -->
<h5>Thống kê hoạt động</h5>
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body text-center">
                <h6><?php echo $job_stats['total_jobs']; ?></h6>
                <small>Tổng tin tuyển dụng</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body text-center">
                <h6><?php echo $job_stats['active_jobs']; ?></h6>
                <small>Tin đang hoạt động</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body text-center">
                <h6><?php echo $application_stats['total_applications']; ?></h6>
                <small>Tổng ứng tuyển</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body text-center">
                <h6><?php echo $application_stats['approved_applications']; ?></h6>
                <small>Ứng viên được duyệt</small>
            </div>
        </div>
    </div>
</div>

<!-- Recent Jobs -->
<?php if (!empty($recent_jobs)): ?>
    <h5>Tin tuyển dụng gần đây</h5>
    <div class="table-responsive">
        <table class="table table-sm">
            <thead>
                <tr>
                    <th>Tiêu đề</th>
                    <th>Lương</th>
                    <th>Địa điểm</th>
                    <th>Ngày tạo</th>
                    <th>Trạng thái</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recent_jobs as $job): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($job['tieu_de']); ?></td>
                        <td><?php echo htmlspecialchars($job['luong'] ?? 'Thỏa thuận'); ?></td>
                        <td><?php echo htmlspecialchars($job['dia_diem']); ?></td>
                        <td><?php echo date('d/m/Y', strtotime($job['ngay_tao'])); ?></td>
                        <td>
                            <?php if ($job['trang_thai'] === 'active'): ?>
                                <span class="badge bg-success">Hoạt động</span>
                            <?php elseif ($job['trang_thai'] === 'inactive'): ?>
                                <span class="badge bg-secondary">Tạm dừng</span>
                            <?php else: ?>
                                <span class="badge bg-warning">Chờ duyệt</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<!-- Verification Status -->
<?php if ($recruiter['cong_ty_id']): ?>
    <div class="alert alert-success mt-3">
        <i class="fa-solid fa-check-circle"></i>
        <strong>Đã xác thực:</strong> Nhà tuyển dụng này đã được liên kết với công ty <?php echo htmlspecialchars($recruiter['ten_cong_ty']); ?>.
        Họ có quyền đăng tin tuyển dụng và quản lý ứng viên cho công ty này.
    </div>
<?php else: ?>
    <div class="alert alert-warning mt-3">
        <i class="fa-solid fa-exclamation-triangle"></i>
        <strong>Cần xác thực:</strong> Nhà tuyển dụng này chưa được liên kết với công ty nào.
        Hãy liên kết họ với công ty tương ứng để đảm bảo tính xác thực của tin tuyển dụng.
    </div>
<?php endif; ?>