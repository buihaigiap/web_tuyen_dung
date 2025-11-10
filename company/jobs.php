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
    SELECT n.nha_td_id, n.cong_ty_id, c.ten_cong_ty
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

// Xử lý tạo tin tuyển dụng mới
$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['create_job'])) {
        if (!$cong_ty_id) {
            $message = '<div class="alert alert-warning">Vui lòng cập nhật thông tin công ty trước khi đăng tin!</div>';
        } else {
            $tieu_de = trim($_POST['tieu_de']);
            $mo_ta = trim($_POST['mo_ta']);
            $yeu_cau = trim($_POST['yeu_cau']);
            $luong_min = !empty($_POST['luong_min']) ? (int)$_POST['luong_min'] : null;
            $luong_max = !empty($_POST['luong_max']) ? (int)$_POST['luong_max'] : null;
            $dia_diem = trim($_POST['dia_diem']);
            $loai_hinh = trim($_POST['loai_hinh']);
            $kinh_nghiem = trim($_POST['kinh_nghiem']);
            $han_nop = trim($_POST['han_nop']);
            $so_luong = (int)$_POST['so_luong'];

            $stmt = $conn->prepare("
                INSERT INTO tin_td (cong_ty_id, nha_td_id, tieu_de, mo_ta, yeu_cau,
                                   luong_min, luong_max, dia_diem, loai_hinh, kinh_nghiem,
                                   han_nop, so_luong, trang_thai)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'active')
            ");
            $stmt->bind_param("iisssiiissssi", $cong_ty_id, $nha_td_id, $tieu_de, $mo_ta, $yeu_cau,
                             $luong_min, $luong_max, $dia_diem, $loai_hinh, $kinh_nghiem,
                             $han_nop, $so_luong);

            if ($stmt->execute()) {
                $message = '<div class="alert alert-success">Đăng tin tuyển dụng thành công!</div>';
            } else {
                $message = '<div class="alert alert-danger">Lỗi đăng tin: ' . $conn->error . '</div>';
            }
        }
    } elseif (isset($_POST['update_status'])) {
        $tin_td_id = (int)$_POST['tin_td_id'];
        $trang_thai = trim($_POST['trang_thai']);

        $stmt = $conn->prepare("UPDATE tin_td SET trang_thai = ?, cap_nhat_luc = NOW() WHERE tin_td_id = ? AND cong_ty_id = ?");
        $stmt->bind_param("sii", $trang_thai, $tin_td_id, $cong_ty_id);

        if ($stmt->execute()) {
            $message = '<div class="alert alert-success">Cập nhật trạng thái thành công!</div>';
        } else {
            $message = '<div class="alert alert-danger">Lỗi cập nhật: ' . $conn->error . '</div>';
        }
    }
}

// Lấy danh sách tin tuyển dụng của công ty
$jobs = [];
if ($cong_ty_id) {
    $stmt = $conn->prepare("
        SELECT tin_td_id, tieu_de, dia_diem, luong_min, luong_max, trang_thai,
               DATE_FORMAT(ngay_dang, '%d/%m/%Y') as ngay_dang,
               DATE_FORMAT(han_nop, '%d/%m/%Y') as han_nop,
               so_luong
        FROM tin_td
        WHERE cong_ty_id = ?
        ORDER BY ngay_dang DESC
    ");
    $stmt->bind_param("i", $cong_ty_id);
    $stmt->execute();
    $jobs = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý tin tuyển dụng - <?php echo htmlspecialchars($ten_cong_ty ?? 'Công ty'); ?></title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <a class="navbar-brand" href="dashboard.php">Company Panel</a>
        <div class="navbar-nav ml-auto">
            <a class="nav-link" href="profile.php">Công ty</a>
            <a class="nav-link active" href="jobs.php">Tin tuyển dụng</a>
            <a class="nav-link" href="../auth/logout.php">Đăng xuất</a>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Quản lý tin tuyển dụng</h2>
            <div>
                <button class="btn btn-outline-secondary mr-2" onclick="refreshJobs()">
                    <i class="fas fa-sync"></i> Làm mới
                </button>
                <button class="btn btn-primary" data-toggle="modal" data-target="#createJobModal">
                    <i class="fas fa-plus"></i> Đăng tin mới
                </button>
            </div>
        </div>

        <?php echo $message; ?>

        <?php if (!$cong_ty_id): ?>
            <div class="alert alert-info">
                <strong>Thông báo:</strong> Bạn cần cập nhật thông tin công ty trước khi có thể đăng tin tuyển dụng.
                <a href="profile.php" class="alert-link">Cập nhật ngay</a>
            </div>
        <?php endif; ?>

        <!-- Bộ lọc và tìm kiếm -->
        <div class="card mb-3">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <input type="text" id="searchInput" class="form-control" placeholder="Tìm kiếm theo tiêu đề...">
                    </div>
                    <div class="col-md-3">
                        <select id="statusFilter" class="form-control">
                            <option value="">Tất cả trạng thái</option>
                            <option value="active">Đang tuyển</option>
                            <option value="inactive">Tạm dừng</option>
                            <option value="expired">Đã hết hạn</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select id="sortBy" class="form-control">
                            <option value="newest">Mới nhất</option>
                            <option value="oldest">Cũ nhất</option>
                            <option value="title">Theo tiêu đề</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-outline-primary btn-block" onclick="applyFilters()">
                            <i class="fas fa-filter"></i> Lọc
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5>Danh sách tin tuyển dụng (<?php echo count($jobs); ?> tin)</h5>
            </div>
            <div class="card-body">
                <?php if (empty($jobs)): ?>
                    <p class="text-muted">Chưa có tin tuyển dụng nào.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Tiêu đề</th>
                                    <th>Địa điểm</th>
                                    <th>Lương</th>
                                    <th>Trạng thái</th>
                                    <th>Ngày đăng</th>
                                    <th>Hạn nộp</th>
                                    <th>Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($jobs as $job): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($job['tieu_de']); ?></td>
                                        <td><?php echo htmlspecialchars($job['dia_diem']); ?></td>
                                        <td>
                                            <?php
                                            if ($job['luong_min'] && $job['luong_max']) {
                                                echo number_format($job['luong_min']) . ' - ' . number_format($job['luong_max']) . ' VND';
                                            } elseif ($job['luong_min']) {
                                                echo 'Từ ' . number_format($job['luong_min']) . ' VND';
                                            } elseif ($job['luong_max']) {
                                                echo 'Đến ' . number_format($job['luong_max']) . ' VND';
                                            } else {
                                                echo 'Thỏa thuận';
                                            }
                                            ?>
                                        </td>
                                        <td>
                                            <form method="POST" class="d-inline status-form" data-job-id="<?php echo $job['tin_td_id']; ?>">
                                                <input type="hidden" name="tin_td_id" value="<?php echo $job['tin_td_id']; ?>">
                                                <select name="trang_thai" class="form-control form-control-sm d-inline-block w-auto status-select" onchange="updateStatus(this)">
                                                    <option value="active" <?php echo ($job['trang_thai'] == 'active') ? 'selected' : ''; ?>>Đang tuyển</option>
                                                    <option value="inactive" <?php echo ($job['trang_thai'] == 'inactive') ? 'selected' : ''; ?>>Tạm dừng</option>
                                                    <option value="expired" <?php echo ($job['trang_thai'] == 'expired') ? 'selected' : ''; ?>>Đã hết hạn</option>
                                                </select>
                                                <input type="hidden" name="update_status" value="1">
                                            </form>
                                            <span class="status-badge ml-2">
                                                <?php
                                                switch($job['trang_thai']) {
                                                    case 'active':
                                                        echo '<span class="badge badge-success">Đang tuyển</span>';
                                                        break;
                                                    case 'inactive':
                                                        echo '<span class="badge badge-warning">Tạm dừng</span>';
                                                        break;
                                                    case 'expired':
                                                        echo '<span class="badge badge-secondary">Đã hết hạn</span>';
                                                        break;
                                                }
                                                ?>
                                            </span>
                                        </td>
                                        <td><?php echo $job['ngay_dang']; ?></td>
                                        <td><?php echo $job['han_nop']; ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-info" onclick="viewJob(<?php echo $job['tin_td_id']; ?>)">
                                                <i class="fas fa-eye"></i> Xem
                                            </button>
                                            <button class="btn btn-sm btn-warning" onclick="editJob(<?php echo $job['tin_td_id']; ?>)">
                                                <i class="fas fa-edit"></i> Sửa
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Modal tạo tin tuyển dụng -->
    <div class="modal fade" id="createJobModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Đăng tin tuyển dụng mới</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Tiêu đề công việc:</label>
                            <input type="text" name="tieu_de" class="form-control" required>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label>Địa điểm làm việc:</label>
                                <input type="text" name="dia_diem" class="form-control" placeholder="Ví dụ: Hà Nội, TP.HCM" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label>Số lượng tuyển:</label>
                                <input type="number" name="so_luong" class="form-control" min="1" value="1" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label>Mức lương tối thiểu (VND):</label>
                                <input type="number" name="luong_min" class="form-control" min="0" step="100000">
                            </div>
                            <div class="form-group col-md-6">
                                <label>Mức lương tối đa (VND):</label>
                                <input type="number" name="luong_max" class="form-control" min="0" step="100000">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label>Loại hình công việc:</label>
                                <select name="loai_hinh" class="form-control" required>
                                    <option value="">Chọn loại hình</option>
                                    <option value="Toàn thời gian">Toàn thời gian</option>
                                    <option value="Bán thời gian">Bán thời gian</option>
                                    <option value="Thực tập">Thực tập</option>
                                    <option value="Freelance">Freelance</option>
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label>Kinh nghiệm yêu cầu:</label>
                                <select name="kinh_nghiem" class="form-control" required>
                                    <option value="">Chọn kinh nghiệm</option>
                                    <option value="Không yêu cầu">Không yêu cầu</option>
                                    <option value="Dưới 1 năm">Dưới 1 năm</option>
                                    <option value="1-3 năm">1-3 năm</option>
                                    <option value="3-5 năm">3-5 năm</option>
                                    <option value="5-10 năm">5-10 năm</option>
                                    <option value="Trên 10 năm">Trên 10 năm</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Hạn nộp hồ sơ:</label>
                            <input type="date" name="han_nop" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Mô tả công việc:</label>
                            <textarea name="mo_ta" class="form-control" rows="4" placeholder="Mô tả chi tiết về công việc, nhiệm vụ..." required></textarea>
                        </div>

                        <div class="form-group">
                            <label>Yêu cầu ứng viên:</label>
                            <textarea name="yeu_cau" class="form-control" rows="4" placeholder="Yêu cầu về kỹ năng, kinh nghiệm, bằng cấp..." required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Hủy</button>
                        <button type="submit" name="create_job" class="btn btn-primary">Đăng tin</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
    <script src="../js/main.js"></script>
    <script>
        function refreshJobs() {
            location.reload();
        }

        function applyFilters() {
            const searchTerm = $('#searchInput').val().toLowerCase();
            const statusFilter = $('#statusFilter').val();
            const sortBy = $('#sortBy').val();

            const rows = $('tbody tr');

            rows.each(function() {
                const row = $(this);
                const title = row.find('td:first').text().toLowerCase();
                const status = row.find('select[name="trang_thai"]').val();

                // Apply search filter
                const matchesSearch = title.includes(searchTerm);

                // Apply status filter
                const matchesStatus = !statusFilter || status === statusFilter;

                // Show/hide row
                if (matchesSearch && matchesStatus) {
                    row.show();
                } else {
                    row.hide();
                }
            });

            // Apply sorting
            const tbody = $('tbody');
            const visibleRows = tbody.find('tr:visible').get();

            if (sortBy === 'title') {
                visibleRows.sort(function(a, b) {
                    const titleA = $(a).find('td:first').text().toLowerCase();
                    const titleB = $(b).find('td:first').text().toLowerCase();
                    return titleA.localeCompare(titleB);
                });
            } else if (sortBy === 'oldest') {
                visibleRows.reverse();
            }

            // Re-append sorted rows
            $.each(visibleRows, function(index, row) {
                tbody.append(row);
            });
        }

        // Auto-apply search filter on input
        $('#searchInput').on('input', function() {
            applyFilters();
        });

        $('#statusFilter').on('change', function() {
            applyFilters();
        });
            const form = $(selectElement).closest('form');
            const jobId = form.data('job-id');
            const newStatus = $(selectElement).val();
            const statusBadge = form.siblings('.status-badge');

            // Show loading state
            $(selectElement).prop('disabled', true);
            statusBadge.html('<span class="badge badge-light">Đang cập nhật...</span>');

            $.ajax({
                url: window.location.href,
                type: 'POST',
                data: form.serialize(),
                success: function(response) {
                    // Update badge based on new status
                    let badgeClass, badgeText;
                    switch(newStatus) {
                        case 'active':
                            badgeClass = 'badge-success';
                            badgeText = 'Đang tuyển';
                            break;
                        case 'inactive':
                            badgeClass = 'badge-warning';
                            badgeText = 'Tạm dừng';
                            break;
                        case 'expired':
                            badgeClass = 'badge-secondary';
                            badgeText = 'Đã hết hạn';
                            break;
                    }
                    statusBadge.html(`<span class="badge ${badgeClass}">${badgeText}</span>`);

                    // Show success message
                    showMessage('Cập nhật trạng thái thành công!', 'success');

                    // Re-enable select
                    $(selectElement).prop('disabled', false);
                },
                error: function() {
                    // Show error message
                    showMessage('Lỗi cập nhật trạng thái!', 'danger');

                    // Reset badge to original state
                    const originalStatus = $(selectElement).find('option:selected').text();
                    statusBadge.html(`<span class="badge badge-secondary">${originalStatus}</span>`);

                    // Re-enable select
                    $(selectElement).prop('disabled', false);
                }
            });
        }

        function showMessage(message, type) {
            const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
            const alertHtml = `<div class="alert ${alertClass} alert-dismissible fade show" role="alert">
                ${message}
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>`;

            // Remove existing alerts
            $('.alert').remove();

            // Add new alert at the top of container
            $('.container').prepend(alertHtml);

            // Auto-hide after 3 seconds
            setTimeout(function() {
                $('.alert').fadeOut();
            }, 3000);
        }

        function viewJob(jobId) {
            // TODO: Thực hiện xem chi tiết tin tuyển dụng - có thể mở modal hoặc chuyển hướng đến trang chi tiết
            alert('Xem chi tiết tin tuyển dụng ID: ' + jobId);
        }

        function editJob(jobId) {
            // TODO: Thực hiện chỉnh sửa tin tuyển dụng - có thể mở modal với form đã điền sẵn
            alert('Chỉnh sửa tin tuyển dụng ID: ' + jobId);
        }

        // Set minimum date for deadline input
        $(document).ready(function() {
            const today = new Date().toISOString().split('T')[0];
            $('input[name="han_nop"]').attr('min', today);
        });
    </script>
</body>
</html>