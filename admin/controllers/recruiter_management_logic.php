<?php
// Recruiter Management Logic
require_once '../../config/config.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../auth/login.php');
    exit();
}

$message = '';
$messageType = 'success';

// Handle POST actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    try {
        switch ($action) {
            case 'update_recruiter':
                $recruiter_id = (int)$_POST['recruiter_id'];
                $ten = trim($_POST['ten']);
                $email = trim($_POST['email']);
                $so_dien_thoai = trim($_POST['so_dien_thoai']);
                $chuc_vu = trim($_POST['chuc_vu']);
                $cong_ty_id = (int)$_POST['cong_ty_id'];

                if (empty($ten) || empty($email)) {
                    throw new Exception('Tên và email là bắt buộc');
                }

                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    throw new Exception('Email không hợp lệ');
                }

                // Check if email already exists for another recruiter
                $stmt = $pdo->prepare("SELECT recruiter_id FROM nha_tuyen_dungs WHERE email = ? AND recruiter_id != ?");
                $stmt->execute([$email, $recruiter_id]);
                if ($stmt->fetch()) {
                    throw new Exception('Email đã tồn tại');
                }

                $stmt = $pdo->prepare("
                    UPDATE nha_tuyen_dungs
                    SET ten = ?, email = ?, so_dien_thoai = ?, chuc_vu = ?, cong_ty_id = ?
                    WHERE recruiter_id = ?
                ");
                $stmt->execute([$ten, $email, $so_dien_thoai, $chuc_vu, $cong_ty_id, $recruiter_id]);

                $message = 'Cập nhật nhà tuyển dụng thành công';
                break;

            case 'lock_recruiter':
                $recruiter_id = (int)$_POST['recruiter_id'];

                $stmt = $pdo->prepare("UPDATE nha_tuyen_dungs SET trang_thai = 'locked' WHERE recruiter_id = ?");
                $stmt->execute([$recruiter_id]);

                $message = 'Đã khóa tài khoản nhà tuyển dụng';
                break;

            case 'unlock_recruiter':
                $recruiter_id = (int)$_POST['recruiter_id'];

                $stmt = $pdo->prepare("UPDATE nha_tuyen_dungs SET trang_thai = 'active' WHERE recruiter_id = ?");
                $stmt->execute([$recruiter_id]);

                $message = 'Đã mở khóa tài khoản nhà tuyển dụng';
                break;

            case 'delete_recruiter':
                $recruiter_id = (int)$_POST['recruiter_id'];

                // Soft delete - set deleted timestamp
                $stmt = $pdo->prepare("UPDATE nha_tuyen_dungs SET xoa_luc = NOW() WHERE recruiter_id = ?");
                $stmt->execute([$recruiter_id]);

                $message = 'Đã xóa nhà tuyển dụng';
                break;

            case 'restore_recruiter':
                $recruiter_id = (int)$_POST['recruiter_id'];

                $stmt = $pdo->prepare("UPDATE nha_tuyen_dungs SET xoa_luc = NULL WHERE recruiter_id = ?");
                $stmt->execute([$recruiter_id]);

                $message = 'Đã khôi phục nhà tuyển dụng';
                break;

            case 'link_company':
                $recruiter_id = (int)$_POST['recruiter_id'];
                $cong_ty_id = (int)$_POST['cong_ty_id'];

                // Verify company exists and is active
                $stmt = $pdo->prepare("SELECT cong_ty_id FROM cong_tys WHERE cong_ty_id = ? AND trang_thai = 'active' AND xoa_luc IS NULL");
                $stmt->execute([$cong_ty_id]);
                if (!$stmt->fetch()) {
                    throw new Exception('Công ty không tồn tại hoặc không hoạt động');
                }

                $stmt = $pdo->prepare("UPDATE nha_tuyen_dungs SET cong_ty_id = ? WHERE recruiter_id = ?");
                $stmt->execute([$cong_ty_id, $recruiter_id]);

                $message = 'Đã liên kết nhà tuyển dụng với công ty';
                break;

            case 'unlink_company':
                $recruiter_id = (int)$_POST['recruiter_id'];

                $stmt = $pdo->prepare("UPDATE nha_tuyen_dungs SET cong_ty_id = NULL WHERE recruiter_id = ?");
                $stmt->execute([$recruiter_id]);

                $message = 'Đã hủy liên kết với công ty';
                break;
        }
    } catch (Exception $e) {
        $message = 'Lỗi: ' . $e->getMessage();
        $messageType = 'danger';
    }
}

// Get filter parameters
$show_deleted = isset($_GET['show_deleted']) && $_GET['show_deleted'] === '1';
$company_filter = isset($_GET['company']) ? (int)$_GET['company'] : null;
$status_filter = $_GET['status'] ?? 'all';

// Build query conditions
$conditions = [];
$params = [];

if (!$show_deleted) {
    $conditions[] = "nt.xoa_luc IS NULL";
}

if ($company_filter) {
    $conditions[] = "nt.cong_ty_id = ?";
    $params[] = $company_filter;
}

if ($status_filter !== 'all') {
    $conditions[] = "nt.trang_thai = ?";
    $params[] = $status_filter;
}

$whereClause = !empty($conditions) ? "WHERE " . implode(" AND ", $conditions) : "";

// Get recruiters with company info
$query = "
    SELECT nt.*, c.ten_cong_ty, c.logo as company_logo,
           COUNT(t.tin_id) as total_jobs,
           COUNT(CASE WHEN t.trang_thai = 'active' THEN 1 END) as active_jobs
    FROM nha_tuyen_dungs nt
    LEFT JOIN cong_tys c ON nt.cong_ty_id = c.cong_ty_id
    LEFT JOIN tin_td t ON nt.recruiter_id = t.recruiter_id
    $whereClause
    GROUP BY nt.recruiter_id, c.ten_cong_ty, c.logo
    ORDER BY nt.ngay_tao DESC
";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$recruiters = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get statistics
$stats = [
    'total_active' => 0,
    'total_locked' => 0,
    'total_deleted' => 0,
    'linked_companies' => 0,
    'unlinked' => 0
];

foreach ($recruiters as $recruiter) {
    if ($recruiter['xoa_luc']) {
        $stats['total_deleted']++;
    } elseif ($recruiter['trang_thai'] === 'locked') {
        $stats['total_locked']++;
    } else {
        $stats['total_active']++;
    }

    if ($recruiter['cong_ty_id']) {
        $stats['linked_companies']++;
    } else {
        $stats['unlinked']++;
    }
}

// Get companies for dropdown
$companies = $pdo->query("
    SELECT cong_ty_id, ten_cong_ty
    FROM cong_tys
    WHERE trang_thai = 'active' AND xoa_luc IS NULL
    ORDER BY ten_cong_ty
")->fetchAll(PDO::FETCH_ASSOC);

// Get current admin info
$admin_id = $_SESSION['admin_id'];
$stmt = $pdo->prepare("SELECT ho_ten, ten_dn FROM admins WHERE admin_id = ?");
$stmt->execute([$admin_id]);
$admin = $stmt->fetch(PDO::FETCH_ASSOC);
?>