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
    echo 'Invalid company ID';
    exit();
}

$company_id = (int)$_GET['id'];

try {
    // Get company details with recruiter info
    $stmt = $pdo->prepare("
        SELECT c.*, n.ten AS ten_nha_tuyen_dung, n.email AS recruiter_email,
               n.so_dien_thoai AS recruiter_phone, n.chuc_vu AS recruiter_position,
               COUNT(t.tin_id) as total_jobs,
               COUNT(CASE WHEN t.trang_thai = 'active' THEN 1 END) as active_jobs
        FROM cong_tys c
        LEFT JOIN nha_tuyen_dungs n ON c.cong_ty_id = n.cong_ty_id
        LEFT JOIN tin_td t ON c.cong_ty_id = t.cong_ty_id
        WHERE c.cong_ty_id = ?
        GROUP BY c.cong_ty_id, n.ten, n.email, n.so_dien_thoai, n.chuc_vu
    ");
    $stmt->execute([$company_id]);
    $company = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$company) {
        http_response_code(404);
        echo 'Company not found';
        exit();
    }

    // Get recent jobs
    $stmt = $pdo->prepare("
        SELECT tin_id, tieu_de, luong, dia_diem, ngay_tao, trang_thai
        FROM tin_td
        WHERE cong_ty_id = ?
        ORDER BY ngay_tao DESC
        LIMIT 5
    ");
    $stmt->execute([$company_id]);
    $recent_jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Get application stats
    $stmt = $pdo->prepare("
        SELECT COUNT(*) as total_applications,
               COUNT(CASE WHEN ut.trang_thai = 'pending' THEN 1 END) as pending_applications,
               COUNT(CASE WHEN ut.trang_thai = 'approved' THEN 1 END) as approved_applications
        FROM ung_tuyens ut
        INNER JOIN tin_td t ON ut.tin_id = t.tin_id
        WHERE t.cong_ty_id = ?
    ");
    $stmt->execute([$company_id]);
    $application_stats = $stmt->fetch(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    http_response_code(500);
    echo 'Database error: ' . $e->getMessage();
    exit();
}
?>

<div class="row">
    <div class="col-md-4">
        <!-- Company Logo -->
        <div class="text-center mb-3">
            <?php if ($company['logo']): ?>
                <img src="../../../<?php echo htmlspecialchars($company['logo']); ?>"
                     alt="Logo" class="img-fluid rounded" style="max-height: 150px;">
            <?php else: ?>
                <div class="bg-light rounded p-4">
                    <i class="fa-solid fa-building fa-3x text-muted"></i>
                </div>
            <?php endif; ?>
        </div>

        <!-- Company Banner -->
        <?php if ($company['banner']): ?>
            <div class="mb-3">
                <img src="../../../<?php echo htmlspecialchars($company['banner']); ?>"
                     alt="Banner" class="img-fluid rounded">
            </div>
        <?php endif; ?>
    </div>

    <div class="col-md-8">
        <!-- Company Info -->
        <h4><?php echo htmlspecialchars($company['ten_cong_ty']); ?></h4>

        <div class="row mb-3">
            <div class="col-sm-6">
                <strong>Email:</strong><br>
                <?php echo htmlspecialchars($company['email']); ?>
            </div>
            <div class="col-sm-6">
                <strong>Số điện thoại:</strong><br>
                <?php echo htmlspecialchars($company['so_dien_thoai'] ?? 'Chưa cập nhật'); ?>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-sm-6">
                <strong>Website:</strong><br>
                <?php if ($company['website']): ?>
                    <a href="<?php echo htmlspecialchars($company['website']); ?>" target="_blank">
                        <?php echo htmlspecialchars($company['website']); ?> <i class="fa-solid fa-external-link-alt"></i>
                    </a>
                <?php else: ?>
                    Chưa cập nhật
                <?php endif; ?>
            </div>
            <div class="col-sm-6">
                <strong>Quy mô:</strong><br>
                <?php echo htmlspecialchars($company['quy_mo'] ?? 'Chưa cập nhật'); ?>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-sm-6">
                <strong>Địa chỉ:</strong><br>
                <?php echo htmlspecialchars($company['dia_chi'] ?? 'Chưa cập nhật'); ?>
            </div>
            <div class="col-sm-6">
                <strong>Trạng thái:</strong><br>
                <?php if ($company['xoa_luc']): ?>
                    <span class="badge bg-danger">Đã xóa</span>
                <?php elseif ($company['trang_thai'] === 'active'): ?>
                    <span class="badge bg-success">Hoạt động</span>
                <?php elseif ($company['trang_thai'] === 'pending'): ?>
                    <span class="badge bg-warning">Chờ duyệt</span>
                <?php else: ?>
                    <span class="badge bg-secondary">Không xác định</span>
                <?php endif; ?>
            </div>
        </div>

        <div class="mb-3">
            <strong>Mô tả:</strong><br>
            <?php echo nl2br(htmlspecialchars($company['mo_ta'] ?? 'Chưa cập nhật')); ?>
        </div>

        <div class="mb-3">
            <strong>Ngày tạo:</strong><br>
            <?php echo date('d/m/Y H:i', strtotime($company['ngay_tao'])); ?>
        </div>
    </div>
</div>

<hr>

<!-- Recruiter Info -->
<?php if ($company['ten_nha_tuyen_dung']): ?>
    <h5>Người đại diện</h5>
    <div class="row mb-3">
        <div class="col-sm-6">
            <strong>Họ tên:</strong><br>
            <?php echo htmlspecialchars($company['ten_nha_tuyen_dung']); ?>
        </div>
        <div class="col-sm-6">
            <strong>Chức vụ:</strong><br>
            <?php echo htmlspecialchars($company['recruiter_position'] ?? 'Chưa cập nhật'); ?>
        </div>
    </div>
    <div class="row mb-3">
        <div class="col-sm-6">
            <strong>Email:</strong><br>
            <?php echo htmlspecialchars($company['recruiter_email']); ?>
        </div>
        <div class="col-sm-6">
            <strong>Số điện thoại:</strong><br>
            <?php echo htmlspecialchars($company['recruiter_phone'] ?? 'Chưa cập nhật'); ?>
        </div>
    </div>
    <hr>
<?php endif; ?>

<!-- Statistics -->
<h5>Thống kê</h5>
<div class="row">
    <div class="col-md-4">
        <div class="card bg-primary text-white">
            <div class="card-body text-center">
                <h6><?php echo $company['total_jobs']; ?></h6>
                <small>Tổng tin tuyển dụng</small>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-success text-white">
            <div class="card-body text-center">
                <h6><?php echo $company['active_jobs']; ?></h6>
                <small>Tin đang hoạt động</small>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-info text-white">
            <div class="card-body text-center">
                <h6><?php echo $application_stats['total_applications']; ?></h6>
                <small>Tổng ứng tuyển</small>
            </div>
        </div>
    </div>
</div>

<!-- Recent Jobs -->
<?php if (!empty($recent_jobs)): ?>
    <hr>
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