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

// Xử lý thêm kỹ năng
$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_skill'])) {
        $kn_id = $_POST['kn_id'];
        $muc_do = $_POST['muc_do'];

        // Kiểm tra kỹ năng đã tồn tại chưa
        $check_stmt = $conn->prepare("SELECT COUNT(*) as count FROM ung_vien_kn WHERE ung_vien_id = ? AND kn_id = ?");
        $check_stmt->bind_param("ii", $ung_vien_id, $kn_id);
        $check_stmt->execute();
        $exists = $check_stmt->get_result()->fetch_assoc()['count'] > 0;

        if ($exists) {
            $message = '<div class="alert alert-warning">Kỹ năng này đã được thêm rồi!</div>';
        } else {
            $stmt = $conn->prepare("INSERT INTO ung_vien_kn (ung_vien_id, kn_id, muc_do) VALUES (?, ?, ?)");
            $stmt->bind_param("iii", $ung_vien_id, $kn_id, $muc_do);
            if ($stmt->execute()) {
                $message = '<div class="alert alert-success">Thêm kỹ năng thành công!</div>';
            } else {
                $message = '<div class="alert alert-danger">Lỗi thêm kỹ năng: ' . $conn->error . '</div>';
            }
        }
    } elseif (isset($_POST['remove_skill'])) {
        $kn_id = $_POST['kn_id'];
        $stmt = $conn->prepare("DELETE FROM ung_vien_kn WHERE ung_vien_id = ? AND kn_id = ?");
        $stmt->bind_param("ii", $ung_vien_id, $kn_id);
        if ($stmt->execute()) {
            $message = '<div class="alert alert-success">Xóa kỹ năng thành công!</div>';
        } else {
            $message = '<div class="alert alert-danger">Lỗi xóa kỹ năng: ' . $conn->error . '</div>';
        }
    }
}

// Lấy danh sách kỹ năng hiện tại của ứng viên
$current_skills = [];
$stmt = $conn->prepare("
    SELECT k.kn_id, k.ten_kn, uvk.muc_do
    FROM ung_vien_kn uvk
    JOIN kn_tu_dien k ON uvk.kn_id = k.kn_id
    WHERE uvk.ung_vien_id = ?
    ORDER BY k.ten_kn
");
$stmt->bind_param("i", $ung_vien_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $current_skills[] = $row;
}

// Lấy danh sách kỹ năng có sẵn để thêm
$available_skills = [];
$stmt = $conn->prepare("
    SELECT kn_id, ten_kn
    FROM kn_tu_dien
    WHERE kn_id NOT IN (
        SELECT kn_id FROM ung_vien_kn WHERE ung_vien_id = ?
    )
    ORDER BY ten_kn
");
$stmt->bind_param("i", $ung_vien_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $available_skills[] = $row;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý kỹ năng - Ứng viên</title>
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
        <h2>Quản lý kỹ năng</h2>

        <?php echo $message; ?>

        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5>Kỹ năng hiện tại</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($current_skills)): ?>
                            <p class="text-muted">Chưa có kỹ năng nào. Hãy thêm kỹ năng mới!</p>
                        <?php else: ?>
                            <div class="list-group">
                                <?php foreach ($current_skills as $skill): ?>
                                    <div class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong><?php echo htmlspecialchars($skill['ten_kn']); ?></strong>
                                            <br>
                                            <small class="text-muted">
                                                Mức độ:
                                                <?php
                                                $levels = ['1' => 'Sơ cấp', '2' => 'Trung cấp', '3' => 'Cao cấp', '4' => 'Chuyên gia'];
                                                echo $levels[$skill['muc_do']] ?? 'Không xác định';
                                                ?>
                                            </small>
                                        </div>
                                        <form method="POST" class="d-inline">
                                            <input type="hidden" name="kn_id" value="<?php echo $skill['kn_id']; ?>">
                                            <button type="submit" name="remove_skill" class="btn btn-sm btn-outline-danger"
                                                    onclick="return confirm('Bạn có chắc muốn xóa kỹ năng này?')">
                                                Xóa
                                            </button>
                                        </form>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5>Thêm kỹ năng mới</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($available_skills)): ?>
                            <p class="text-muted">Đã thêm tất cả kỹ năng có sẵn!</p>
                        <?php else: ?>
                            <form method="POST">
                                <div class="form-group">
                                    <label>Chọn kỹ năng:</label>
                                    <select name="kn_id" class="form-control" required>
                                        <option value="">-- Chọn kỹ năng --</option>
                                        <?php foreach ($available_skills as $skill): ?>
                                            <option value="<?php echo $skill['kn_id']; ?>">
                                                <?php echo htmlspecialchars($skill['ten_kn']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Mức độ thành thạo:</label>
                                    <select name="muc_do" class="form-control" required>
                                        <option value="">-- Chọn mức độ --</option>
                                        <option value="1">Sơ cấp (1)</option>
                                        <option value="2">Trung cấp (2)</option>
                                        <option value="3">Cao cấp (3)</option>
                                        <option value="4">Chuyên gia (4)</option>
                                    </select>
                                </div>

                                <button type="submit" name="add_skill" class="btn btn-success btn-block">Thêm kỹ năng</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-header">
                        <h5>Menu nhanh</h5>
                    </div>
                    <div class="card-body">
                        <a href="profile.php" class="btn btn-outline-primary btn-block mb-2">Quản lý hồ sơ</a>
                        <a href="cv.php" class="btn btn-outline-success btn-block mb-2">Upload CV</a>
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