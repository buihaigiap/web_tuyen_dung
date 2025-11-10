        <!-- RECRUITER MANAGEMENT CONTENT -->
        <div class="content-box">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3><i class="fa-solid fa-user-tie"></i> Quản lý Nhà tuyển dụng</h3>
                <div class="d-flex gap-2">
                    <a href="?show_deleted=1" class="btn btn-outline-secondary">
                        <i class="fa-solid fa-trash"></i> Xem đã xóa (<?php echo $stats['total_deleted']; ?>)
                    </a>
                    <a href="?" class="btn btn-outline-primary">
                        <i class="fa-solid fa-list"></i> Xem hoạt động
                    </a>
                </div>
            </div>

            <!-- Thông báo -->
            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
                    <?php echo htmlspecialchars($message); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Bộ lọc -->
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-4">
                            <label for="company" class="form-label">Lọc theo công ty</label>
                            <select class="form-select" id="company" name="company">
                                <option value="">Tất cả công ty</option>
                                <?php foreach ($companies as $company): ?>
                                    <option value="<?php echo $company['cong_ty_id']; ?>"
                                            <?php echo ($company_filter == $company['cong_ty_id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($company['ten_cong_ty']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="status" class="form-label">Trạng thái</label>
                            <select class="form-select" id="status" name="status">
                                <option value="all" <?php echo ($status_filter === 'all') ? 'selected' : ''; ?>>Tất cả</option>
                                <option value="active" <?php echo ($status_filter === 'active') ? 'selected' : ''; ?>>Hoạt động</option>
                                <option value="locked" <?php echo ($status_filter === 'locked') ? 'selected' : ''; ?>>Đã khóa</option>
                            </select>
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary me-2">
                                <i class="fa-solid fa-filter"></i> Lọc
                            </button>
                            <a href="?" class="btn btn-outline-secondary">
                                <i class="fa-solid fa-times"></i> Xóa lọc
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Thống kê nhanh -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body text-center">
                            <h5><?php echo $stats['total_active']; ?></h5>
                            <small>Hoạt động</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body text-center">
                            <h5><?php echo $stats['total_locked']; ?></h5>
                            <small>Đã khóa</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body text-center">
                            <h5><?php echo $stats['linked_companies']; ?></h5>
                            <small>Có công ty</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-secondary text-white">
                        <div class="card-body text-center">
                            <h5><?php echo $stats['unlinked']; ?></h5>
                            <small>Chưa có công ty</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bảng danh sách nhà tuyển dụng -->
            <div class="table-responsive">
                <table id="recruitersTable" class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Họ tên</th>
                            <th>Email</th>
                            <th>Công ty</th>
                            <th>Chức vụ</th>
                            <th>Trạng thái</th>
                            <th>Tin tuyển dụng</th>
                            <th>Ngày tạo</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recruiters as $recruiter): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($recruiter['ten']); ?></strong>
                                    <?php if ($recruiter['so_dien_thoai']): ?>
                                        <br><small class="text-muted">
                                            <i class="fa-solid fa-phone"></i> <?php echo htmlspecialchars($recruiter['so_dien_thoai']); ?>
                                        </small>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($recruiter['email']); ?></td>
                                <td>
                                    <?php if ($recruiter['cong_ty_id']): ?>
                                        <div class="d-flex align-items-center">
                                            <?php if ($recruiter['company_logo']): ?>
                                                <img src="../../../<?php echo htmlspecialchars($recruiter['company_logo']); ?>"
                                                     alt="Logo" class="company-logo-small me-2">
                                            <?php endif; ?>
                                            <span><?php echo htmlspecialchars($recruiter['ten_cong_ty']); ?></span>
                                        </div>
                                    <?php else: ?>
                                        <span class="badge bg-warning">Chưa liên kết</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($recruiter['chuc_vu'] ?? 'Chưa cập nhật'); ?></td>
                                <td>
                                    <?php if ($recruiter['xoa_luc']): ?>
                                        <span class="badge bg-danger">Đã xóa</span>
                                    <?php elseif ($recruiter['trang_thai'] === 'locked'): ?>
                                        <span class="badge bg-warning">Đã khóa</span>
                                    <?php elseif ($recruiter['trang_thai'] === 'active'): ?>
                                        <span class="badge bg-success">Hoạt động</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Không xác định</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-primary"><?php echo $recruiter['total_jobs']; ?> tin</span>
                                    <?php if ($recruiter['active_jobs'] > 0): ?>
                                        <br><small class="text-success"><?php echo $recruiter['active_jobs']; ?> đang hoạt động</small>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo date('d/m/Y', strtotime($recruiter['ngay_tao'])); ?></td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <button class="btn btn-sm btn-info me-1" onclick="viewRecruiter(<?php echo $recruiter['recruiter_id']; ?>)">
                                            <i class="fa-solid fa-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-warning me-1" onclick="editRecruiter(<?php echo $recruiter['recruiter_id']; ?>)">
                                            <i class="fa-solid fa-edit"></i>
                                        </button>
                                        <?php if (!$recruiter['xoa_luc']): ?>
                                            <?php if ($recruiter['trang_thai'] === 'active'): ?>
                                                <button class="btn btn-sm btn-warning me-1" onclick="lockRecruiter(<?php echo $recruiter['recruiter_id']; ?>, '<?php echo htmlspecialchars($recruiter['ten']); ?>')">
                                                    <i class="fa-solid fa-lock"></i>
                                                </button>
                                            <?php else: ?>
                                                <button class="btn btn-sm btn-success me-1" onclick="unlockRecruiter(<?php echo $recruiter['recruiter_id']; ?>, '<?php echo htmlspecialchars($recruiter['ten']); ?>')">
                                                    <i class="fa-solid fa-unlock"></i>
                                                </button>
                                            <?php endif; ?>
                                            <button class="btn btn-sm btn-danger" onclick="deleteRecruiter(<?php echo $recruiter['recruiter_id']; ?>, '<?php echo htmlspecialchars($recruiter['ten']); ?>')">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        <?php else: ?>
                                            <button class="btn btn-sm btn-success" onclick="restoreRecruiter(<?php echo $recruiter['recruiter_id']; ?>, '<?php echo htmlspecialchars($recruiter['ten']); ?>')">
                                                <i class="fa-solid fa-undo"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal Xem chi tiết nhà tuyển dụng -->
        <div class="modal fade" id="viewRecruiterModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Chi tiết nhà tuyển dụng</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body" id="recruiterDetails">
                        <!-- Content will be loaded here -->
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Chỉnh sửa nhà tuyển dụng -->
        <div class="modal fade" id="editRecruiterModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Chỉnh sửa nhà tuyển dụng</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form method="POST">
                        <div class="modal-body" id="editRecruiterForm">
                            <!-- Form will be loaded here -->
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                            <button type="submit" class="btn btn-primary">Cập nhật</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Khóa tài khoản -->
        <div class="modal fade" id="lockRecruiterModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Khóa tài khoản nhà tuyển dụng</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form method="POST">
                        <div class="modal-body">
                            <input type="hidden" name="action" value="lock_recruiter">
                            <input type="hidden" name="recruiter_id" id="lock_recruiter_id">

                            <p>Bạn có chắc muốn khóa tài khoản của <strong id="lock_recruiter_name"></strong>?</p>
                            <div class="alert alert-warning">
                                <i class="fa-solid fa-exclamation-triangle"></i>
                                Tài khoản bị khóa sẽ không thể đăng nhập và quản lý tin tuyển dụng.
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                            <button type="submit" class="btn btn-warning">Khóa tài khoản</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Mở khóa tài khoản -->
        <div class="modal fade" id="unlockRecruiterModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Mở khóa tài khoản nhà tuyển dụng</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form method="POST">
                        <div class="modal-body">
                            <input type="hidden" name="action" value="unlock_recruiter">
                            <input type="hidden" name="recruiter_id" id="unlock_recruiter_id">

                            <p>Bạn có chắc muốn mở khóa tài khoản của <strong id="unlock_recruiter_name"></strong>?</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                            <button type="submit" class="btn btn-success">Mở khóa</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Xóa nhà tuyển dụng -->
        <div class="modal fade" id="deleteRecruiterModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Xác nhận xóa nhà tuyển dụng</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form method="POST">
                        <div class="modal-body">
                            <input type="hidden" name="action" value="delete_recruiter">
                            <input type="hidden" name="recruiter_id" id="delete_recruiter_id">

                            <p>Bạn có chắc muốn xóa nhà tuyển dụng <strong id="delete_recruiter_name"></strong>?</p>
                            <div class="alert alert-danger">
                                <i class="fa-solid fa-exclamation-triangle"></i>
                                Hành động này sẽ ẩn nhà tuyển dụng khỏi hệ thống nhưng có thể khôi phục lại.
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                            <button type="submit" class="btn btn-danger">Xóa nhà tuyển dụng</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Khôi phục nhà tuyển dụng -->
        <div class="modal fade" id="restoreRecruiterModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Khôi phục nhà tuyển dụng</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form method="POST">
                        <div class="modal-body">
                            <input type="hidden" name="action" value="restore_recruiter">
                            <input type="hidden" name="recruiter_id" id="restore_recruiter_id">

                            <p>Bạn có chắc muốn khôi phục nhà tuyển dụng <strong id="restore_recruiter_name"></strong>?</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                            <button type="submit" class="btn btn-success">Khôi phục</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    <script>
        // Initialize DataTable
        $(document).ready(function() {
            $('#recruitersTable').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.13.4/i18n/vi.json"
                },
                "pageLength": 25,
                "order": [[ 6, "desc" ]]
            });
        });

        // View recruiter details
        function viewRecruiter(recruiterId) {
            fetch(`get_recruiter_details.php?id=${recruiterId}`)
                .then(response => response.text())
                .then(data => {
                    document.getElementById('recruiterDetails').innerHTML = data;
                    new bootstrap.Modal(document.getElementById('viewRecruiterModal')).show();
                })
                .catch(error => {
                    alert('Lỗi khi tải thông tin nhà tuyển dụng');
                });
        }

        // Edit recruiter
        function editRecruiter(recruiterId) {
            fetch(`get_recruiter_edit_form.php?id=${recruiterId}`)
                .then(response => response.text())
                .then(data => {
                    document.getElementById('editRecruiterForm').innerHTML = data;
                    new bootstrap.Modal(document.getElementById('editRecruiterModal')).show();
                })
                .catch(error => {
                    alert('Lỗi khi tải form chỉnh sửa');
                });
        }

        // Lock recruiter
        function lockRecruiter(recruiterId, recruiterName) {
            document.getElementById('lock_recruiter_id').value = recruiterId;
            document.getElementById('lock_recruiter_name').textContent = recruiterName;

            new bootstrap.Modal(document.getElementById('lockRecruiterModal')).show();
        }

        // Unlock recruiter
        function unlockRecruiter(recruiterId, recruiterName) {
            document.getElementById('unlock_recruiter_id').value = recruiterId;
            document.getElementById('unlock_recruiter_name').textContent = recruiterName;

            new bootstrap.Modal(document.getElementById('unlockRecruiterModal')).show();
        }

        // Delete recruiter
        function deleteRecruiter(recruiterId, recruiterName) {
            document.getElementById('delete_recruiter_id').value = recruiterId;
            document.getElementById('delete_recruiter_name').textContent = recruiterName;

            new bootstrap.Modal(document.getElementById('deleteRecruiterModal')).show();
        }

        // Restore recruiter
        function restoreRecruiter(recruiterId, recruiterName) {
            document.getElementById('restore_recruiter_id').value = recruiterId;
            document.getElementById('restore_recruiter_name').textContent = recruiterName;

            new bootstrap.Modal(document.getElementById('restoreRecruiterModal')).show();
        }
    </script>