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
    // Get company details
    $stmt = $pdo->prepare("SELECT * FROM cong_tys WHERE cong_ty_id = ?");
    $stmt->execute([$company_id]);
    $company = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$company) {
        http_response_code(404);
        echo 'Company not found';
        exit();
    }

} catch (PDOException $e) {
    http_response_code(500);
    echo 'Database error: ' . $e->getMessage();
    exit();
}
?>

<input type="hidden" name="action" value="update_company">
<input type="hidden" name="cong_ty_id" value="<?php echo $company['cong_ty_id']; ?>">

<div class="row">
    <div class="col-md-6">
        <div class="mb-3">
            <label for="ten_cong_ty" class="form-label">Tên công ty *</label>
            <input type="text" class="form-control" id="ten_cong_ty" name="ten_cong_ty"
                   value="<?php echo htmlspecialchars($company['ten_cong_ty']); ?>" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email *</label>
            <input type="email" class="form-control" id="email" name="email"
                   value="<?php echo htmlspecialchars($company['email']); ?>" required>
        </div>

        <div class="mb-3">
            <label for="so_dien_thoai" class="form-label">Số điện thoại</label>
            <input type="tel" class="form-control" id="so_dien_thoai" name="so_dien_thoai"
                   value="<?php echo htmlspecialchars($company['so_dien_thoai'] ?? ''); ?>">
        </div>

        <div class="mb-3">
            <label for="website" class="form-label">Website</label>
            <input type="url" class="form-control" id="website" name="website"
                   value="<?php echo htmlspecialchars($company['website'] ?? ''); ?>"
                   placeholder="https://example.com">
        </div>

        <div class="mb-3">
            <label for="quy_mo" class="form-label">Quy mô công ty</label>
            <select class="form-control" id="quy_mo" name="quy_mo">
                <option value="">Chọn quy mô</option>
                <option value="1-10" <?php echo ($company['quy_mo'] === '1-10') ? 'selected' : ''; ?>>1-10 nhân viên</option>
                <option value="11-50" <?php echo ($company['quy_mo'] === '11-50') ? 'selected' : ''; ?>>11-50 nhân viên</option>
                <option value="51-200" <?php echo ($company['quy_mo'] === '51-200') ? 'selected' : ''; ?>>51-200 nhân viên</option>
                <option value="201-500" <?php echo ($company['quy_mo'] === '201-500') ? 'selected' : ''; ?>>201-500 nhân viên</option>
                <option value="501-1000" <?php echo ($company['quy_mo'] === '501-1000') ? 'selected' : ''; ?>>501-1000 nhân viên</option>
                <option value="1000+" <?php echo ($company['quy_mo'] === '1000+') ? 'selected' : ''; ?>>1000+ nhân viên</option>
            </select>
        </div>
    </div>

    <div class="col-md-6">
        <div class="mb-3">
            <label for="dia_chi" class="form-label">Địa chỉ</label>
            <textarea class="form-control" id="dia_chi" name="dia_chi" rows="3"><?php echo htmlspecialchars($company['dia_chi'] ?? ''); ?></textarea>
        </div>

        <div class="mb-3">
            <label for="mo_ta" class="form-label">Mô tả công ty</label>
            <textarea class="form-control" id="mo_ta" name="mo_ta" rows="4"><?php echo htmlspecialchars($company['mo_ta'] ?? ''); ?></textarea>
        </div>

        <div class="mb-3">
            <label for="trang_thai" class="form-label">Trạng thái</label>
            <select class="form-control" id="trang_thai" name="trang_thai">
                <option value="pending" <?php echo ($company['trang_thai'] === 'pending') ? 'selected' : ''; ?>>Chờ duyệt</option>
                <option value="active" <?php echo ($company['trang_thai'] === 'active') ? 'selected' : ''; ?>>Hoạt động</option>
                <option value="inactive" <?php echo ($company['trang_thai'] === 'inactive') ? 'selected' : ''; ?>>Tạm dừng</option>
            </select>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="mb-3">
            <label for="logo" class="form-label">Logo công ty</label>
            <input type="file" class="form-control" id="logo" name="logo" accept="image/*">
            <div class="form-text">
                <?php if ($company['logo']): ?>
                    <div class="mt-2">
                        <img src="../../../<?php echo htmlspecialchars($company['logo']); ?>"
                             alt="Current logo" style="max-height: 50px;">
                        <br><small class="text-muted">Logo hiện tại. Chọn file mới để thay đổi.</small>
                    </div>
                <?php else: ?>
                    Chưa có logo. Chọn file ảnh để upload.
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="mb-3">
            <label for="banner" class="form-label">Banner công ty</label>
            <input type="file" class="form-control" id="banner" name="banner" accept="image/*">
            <div class="form-text">
                <?php if ($company['banner']): ?>
                    <div class="mt-2">
                        <img src="../../../<?php echo htmlspecialchars($company['banner']); ?>"
                             alt="Current banner" style="max-height: 50px;">
                        <br><small class="text-muted">Banner hiện tại. Chọn file mới để thay đổi.</small>
                    </div>
                <?php else: ?>
                    Chưa có banner. Chọn file ảnh để upload.
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="alert alert-info">
    <i class="fa-solid fa-info-circle"></i>
    <strong>Lưu ý:</strong> Chỉ upload file ảnh (JPG, PNG, GIF) với kích thước tối đa 5MB cho mỗi file.
</div>