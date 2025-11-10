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
    // Get recruiter details
    $stmt = $pdo->prepare("SELECT * FROM nha_tuyen_dungs WHERE recruiter_id = ?");
    $stmt->execute([$recruiter_id]);
    $recruiter = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$recruiter) {
        http_response_code(404);
        echo 'Recruiter not found';
        exit();
    }

    // Get all active companies for dropdown
    $companies = $pdo->query("
        SELECT cong_ty_id, ten_cong_ty
        FROM cong_tys
        WHERE trang_thai = 'active' AND xoa_luc IS NULL
        ORDER BY ten_cong_ty
    ")->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    http_response_code(500);
    echo 'Database error: ' . $e->getMessage();
    exit();
}
?>

<input type="hidden" name="action" value="update_recruiter">
<input type="hidden" name="recruiter_id" value="<?php echo $recruiter['recruiter_id']; ?>">

<div class="row">
    <div class="col-md-6">
        <div class="mb-3">
            <label for="ten" class="form-label">Họ tên *</label>
            <input type="text" class="form-control" id="ten" name="ten"
                   value="<?php echo htmlspecialchars($recruiter['ten']); ?>" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email công việc *</label>
            <input type="email" class="form-control" id="email" name="email"
                   value="<?php echo htmlspecialchars($recruiter['email']); ?>" required>
            <div class="form-text">Email này sẽ được sử dụng để liên hệ và xác thực</div>
        </div>

        <div class="mb-3">
            <label for="so_dien_thoai" class="form-label">Số điện thoại</label>
            <input type="tel" class="form-control" id="so_dien_thoai" name="so_dien_thoai"
                   value="<?php echo htmlspecialchars($recruiter['so_dien_thoai'] ?? ''); ?>">
        </div>

        <div class="mb-3">
            <label for="chuc_vu" class="form-label">Chức vụ</label>
            <input type="text" class="form-control" id="chuc_vu" name="chuc_vu"
                   value="<?php echo htmlspecialchars($recruiter['chuc_vu'] ?? ''); ?>"
                   placeholder="Ví dụ: HR Manager, Recruitment Specialist">
            <div class="form-text">Chức vụ trong công ty để xác thực quyền đăng tin</div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="mb-3">
            <label for="cong_ty_id" class="form-label">Công ty liên kết *</label>
            <select class="form-control" id="cong_ty_id" name="cong_ty_id" required>
                <option value="">Chọn công ty</option>
                <?php foreach ($companies as $company): ?>
                    <option value="<?php echo $company['cong_ty_id']; ?>"
                            <?php echo ($recruiter['cong_ty_id'] == $company['cong_ty_id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($company['ten_cong_ty']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <div class="form-text">
                Liên kết nhà tuyển dụng với công ty để xác thực quyền đăng tin tuyển dụng
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Thông tin tài khoản</label>
            <div class="border p-3 bg-light">
                <div class="row">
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
                    <div class="col-sm-6">
                        <strong>Ngày tạo:</strong><br>
                        <?php echo date('d/m/Y', strtotime($recruiter['ngay_tao'])); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="alert alert-info">
    <i class="fa-solid fa-info-circle"></i>
    <strong>Lưu ý:</strong>
    <ul class="mb-0 mt-2">
        <li>Email và tên là thông tin bắt buộc</li>
        <li>Phải liên kết với công ty để nhà tuyển dụng có thể đăng tin</li>
        <li>Chức vụ giúp xác thực quyền hạn của nhà tuyển dụng</li>
        <li>Số điện thoại dùng để liên hệ khi cần thiết</li>
    </ul>
</div>