<?php
session_start();
require_once '../config/config.php';

// Kiểm tra đăng nhập và vai trò ứng viên
if (!isset($_SESSION['user_id']) || $_SESSION['vai_tro'] != 3) {
    header("Location: ../auth/login.php");
    exit();
}

// Lấy ID ứng viên
$stmt = $conn->prepare("SELECT ung_vien_id FROM ung_viens WHERE tai_khoan_id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$ung_vien_id = $stmt->get_result()->fetch_assoc()['ung_vien_id'];

// Xử lý upload file
$message = '';
$upload_dir = '../uploads/cv/';

// Tạo thư mục upload nếu chưa tồn tại
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['upload_cv'])) {
        $tieu_de = trim($_POST['tieu_de']);
        $mac_dinh = isset($_POST['mac_dinh']) ? 1 : 0;

        // Xử lý file upload
        if (isset($_FILES['cv_file']) && $_FILES['cv_file']['error'] == 0) {
            $file_name = $_FILES['cv_file']['name'];
            $file_tmp = $_FILES['cv_file']['tmp_name'];
            $file_size = $_FILES['cv_file']['size'];
            $file_type = $_FILES['cv_file']['type'];

            // Kiểm tra loại file (chỉ cho phép PDF, DOC, DOCX)
            $allowed_types = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
            $allowed_extensions = ['pdf', 'doc', 'docx'];
            $file_extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

            if (!in_array($file_type, $allowed_types) && !in_array($file_extension, $allowed_extensions)) {
                $message = '<div class="alert alert-danger">Chỉ cho phép upload file PDF, DOC, DOCX!</div>';
            } elseif ($file_size > 5 * 1024 * 1024) { // 5MB
                $message = '<div class="alert alert-danger">File không được vượt quá 5MB!</div>';
            } else {
                // Tạo tên file duy nhất
                $new_file_name = uniqid('cv_') . '_' . time() . '.' . $file_extension;
                $file_path = $upload_dir . $new_file_name;

                if (move_uploaded_file($file_tmp, $file_path)) {
                    // Nếu đặt làm mặc định, cập nhật các CV khác thành không mặc định
                    if ($mac_dinh) {
                        $update_stmt = $conn->prepare("UPDATE cvs SET mac_dinh = 0 WHERE ung_vien_id = ?");
                        $update_stmt->bind_param("i", $ung_vien_id);
                        $update_stmt->execute();
                    }

                    // Lưu thông tin vào database
                    $stmt = $conn->prepare("INSERT INTO cvs (ung_vien_id, tieu_de, tep_url, mac_dinh) VALUES (?, ?, ?, ?)");
                    $stmt->bind_param("issi", $ung_vien_id, $tieu_de, $new_file_name, $mac_dinh);

                    if ($stmt->execute()) {
                        // Lưu vào bảng dinh_kems để theo dõi
                        $cv_id = $conn->insert_id;
                        $dinh_kem_stmt = $conn->prepare("INSERT INTO dinh_kems (chu_so_huu_tai_khoan_id, tep_url, ten_tep, mime_type, doi_tuong, doi_tuong_id) VALUES (?, ?, ?, ?, 'cv', ?)");
                        $dinh_kem_stmt->bind_param("isssi", $_SESSION['user_id'], $new_file_name, $file_name, $file_type, $cv_id);
                        $dinh_kem_stmt->execute();

                        $message = '<div class="alert alert-success">Upload CV thành công!</div>';
                    } else {
                        // Xóa file nếu lưu DB thất bại
                        unlink($file_path);
                        $message = '<div class="alert alert-danger">Lỗi lưu thông tin CV: ' . $conn->error . '</div>';
                    }
                } else {
                    $message = '<div class="alert alert-danger">Lỗi upload file!</div>';
                }
            }
        } else {
            $message = '<div class="alert alert-danger">Vui lòng chọn file để upload!</div>';
        }
    } elseif (isset($_POST['set_default'])) {
        $cv_id = $_POST['cv_id'];

        // Cập nhật tất cả CV thành không mặc định
        $update_stmt = $conn->prepare("UPDATE cvs SET mac_dinh = 0 WHERE ung_vien_id = ?");
        $update_stmt->bind_param("i", $ung_vien_id);
        $update_stmt->execute();

        // Đặt CV được chọn thành mặc định
        $update_stmt = $conn->prepare("UPDATE cvs SET mac_dinh = 1 WHERE cv_id = ? AND ung_vien_id = ?");
        $update_stmt->bind_param("ii", $cv_id, $ung_vien_id);
        $update_stmt->execute();

        $message = '<div class="alert alert-success">Đã đặt CV mặc định!</div>';
    } elseif (isset($_POST['delete_cv'])) {
        $cv_id = $_POST['cv_id'];

        // Lấy thông tin file để xóa
        $stmt = $conn->prepare("SELECT tep_url FROM cvs WHERE cv_id = ? AND ung_vien_id = ?");
        $stmt->bind_param("ii", $cv_id, $ung_vien_id);
        $stmt->execute();
        $cv_data = $stmt->get_result()->fetch_assoc();

        if ($cv_data) {
            // Xóa file vật lý
            $file_path = $upload_dir . $cv_data['tep_url'];
            if (file_exists($file_path)) {
                unlink($file_path);
            }

            // Xóa khỏi database
            $stmt = $conn->prepare("DELETE FROM cvs WHERE cv_id = ? AND ung_vien_id = ?");
            $stmt->bind_param("ii", $cv_id, $ung_vien_id);
            $stmt->execute();

            // Xóa khỏi dinh_kems
            $stmt = $conn->prepare("DELETE FROM dinh_kems WHERE doi_tuong = 'cv' AND doi_tuong_id = ?");
            $stmt->bind_param("i", $cv_id);
            $stmt->execute();

            $message = '<div class="alert alert-success">Xóa CV thành công!</div>';
        }
    }
}

// Lấy danh sách CV của ứng viên
$cv_list = [];
$stmt = $conn->prepare("SELECT cv_id, tieu_de, tep_url, mac_dinh, tao_luc FROM cvs WHERE ung_vien_id = ? ORDER BY mac_dinh DESC, tao_luc DESC");
$stmt->bind_param("i", $ung_vien_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $cv_list[] = $row;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý CV - Ứng viên</title>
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
        <h2>Quản lý CV và hồ sơ</h2>

        <?php echo $message; ?>

        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5>Upload CV mới</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data">
                            <div class="form-group">
                                <label>Tiêu đề CV:</label>
                                <input type="text" name="tieu_de" class="form-control" placeholder="Ví dụ: CV Frontend Developer" required>
                            </div>

                            <div class="form-group">
                                <label>Chọn file CV:</label>
                                <input type="file" name="cv_file" class="form-control-file" accept=".pdf,.doc,.docx" required>
                                <small class="form-text text-muted">Chỉ chấp nhận file PDF, DOC, DOCX. Dung lượng tối đa 5MB.</small>
                            </div>

                            <div class="form-check">
                                <input type="checkbox" name="mac_dinh" class="form-check-input" id="mac_dinh">
                                <label class="form-check-label" for="mac_dinh">Đặt làm CV mặc định</label>
                            </div>

                            <button type="submit" name="upload_cv" class="btn btn-success btn-block mt-3">Upload CV</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5>CV đã upload</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($cv_list)): ?>
                            <p class="text-muted">Chưa có CV nào. Hãy upload CV đầu tiên!</p>
                        <?php else: ?>
                            <div class="list-group">
                                <?php foreach ($cv_list as $cv): ?>
                                    <div class="list-group-item">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div class="flex-grow-1">
                                                <h6 class="mb-1">
                                                    <?php echo htmlspecialchars($cv['tieu_de']); ?>
                                                    <?php if ($cv['mac_dinh']): ?>
                                                        <span class="badge badge-primary">Mặc định</span>
                                                    <?php endif; ?>
                                                </h6>
                                                <p class="mb-1">
                                                    <small class="text-muted">
                                                        Upload: <?php echo date('d/m/Y H:i', strtotime($cv['tao_luc'])); ?>
                                                    </small>
                                                </p>
                                                <a href="../uploads/cv/<?php echo $cv['tep_url']; ?>" target="_blank" class="btn btn-sm btn-outline-info mr-1">
                                                    Xem
                                                </a>
                                                <?php if (!$cv['mac_dinh']): ?>
                                                    <form method="POST" class="d-inline">
                                                        <input type="hidden" name="cv_id" value="<?php echo $cv['cv_id']; ?>">
                                                        <button type="submit" name="set_default" class="btn btn-sm btn-outline-warning mr-1">
                                                            Đặt mặc định
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                                <form method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc muốn xóa CV này?')">
                                                    <input type="hidden" name="cv_id" value="<?php echo $cv['cv_id']; ?>">
                                                    <button type="submit" name="delete_cv" class="btn btn-sm btn-outline-danger">
                                                        Xóa
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-header">
                        <h5>Menu nhanh</h5>
                    </div>
                    <div class="card-body">
                        <a href="profile.php" class="btn btn-outline-primary btn-block mb-2">Quản lý hồ sơ</a>
                        <a href="skills.php" class="btn btn-outline-info btn-block mb-2">Quản lý kỹ năng</a>
                        <a href="dashboard.php" class="btn btn-outline-secondary btn-block">Về Dashboard</a>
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