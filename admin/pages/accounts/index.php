<?php
require_once '../../controllers/accounts_logic.php';
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý tài khoản - Hệ thống tuyển dụng</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <!-- DataTables -->
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

    <style>
        body {
            background-color: #f5f7fa;
            font-family: "Segoe UI", sans-serif;
        }

        /* SIDEBAR */
        .sidebar {
            height: 100vh;
            background: #1f2937;
            color: white;
            position: fixed;
            width: 250px;
            padding-top: 20px;
        }

        .sidebar .brand {
            font-size: 22px;
            font-weight: bold;
            text-align: center;
            color: #fff;
            margin-bottom: 30px;
        }

        .sidebar .menu-item {
            padding: 14px 20px;
            font-size: 16px;
            transition: 0.2s;
            border-radius: 6px;
            cursor: pointer;
            margin: 4px 10px;
            display: flex;
            align-items: center;
            text-decoration: none;
            color: white;
        }

        .sidebar .menu-item i {
            margin-right: 12px;
            font-size: 18px;
        }

        .sidebar .menu-item:hover {
            background-color: #374151;
        }

        .sidebar .menu-item.active {
            background-color: #4b5563;
        }

        /* MAIN CONTENT */
        .main-content {
            margin-left: 250px;
            padding: 25px;
        }

        .topbar {
            background: #fff;
            padding: 15px 20px;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .username {
            font-weight: 600;
            font-size: 17px;
            color: #374151;
        }

        .logout-btn {
            text-decoration: none;
            color: #dc3545;
            font-weight: 500;
        }

        .logout-btn:hover {
            color: #b02a37;
        }

        .content-box {
            background: white;
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .status-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
        }

        .status-active {
            background-color: #d4edda;
            color: #155724;
        }

        .status-locked {
            background-color: #f8d7da;
            color: #721c24;
        }

        .role-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
        }

        .role-admin {
            background-color: #cce5ff;
            color: #004085;
        }

        .role-recruiter {
            background-color: #d1ecf1;
            color: #0c5460;
        }

        .role-candidate {
            background-color: #d4edda;
            color: #155724;
        }

        .action-btn {
            padding: 4px 8px;
            margin: 0 2px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
        }

        .btn-edit {
            background-color: #ffc107;
            color: white;
        }

        .btn-lock {
            background-color: #dc3545;
            color: white;
        }

        .btn-unlock {
            background-color: #28a745;
            color: white;
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="brand">ADMIN PANEL</div>

        <a href="../dashboard/index.php" class="menu-item"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
        <a href="index.php" class="menu-item active"><i class="fa-solid fa-user"></i> Quản lý tài khoản</a>
        <a href="../company_management/index.php" class="menu-item"><i class="fa-solid fa-building"></i> Quản lý công ty</a>
        <a href="../recruiter_management/index.php" class="menu-item"><i class="fa-solid fa-user-tie"></i> Quản lý nhà tuyển dụng</a>
        <a href="#" class="menu-item"><i class="fa-solid fa-clipboard-list"></i> Quản lý tin tuyển dụng</a>
        <a href="#" class="menu-item"><i class="fa-solid fa-chart-pie"></i> Thống kê</a>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">

        <!-- TOP BAR -->
        <div class="topbar">
            <div class="username">Xin chào,
                <strong><?php echo htmlspecialchars($admin['ho_ten'] ?? $admin['ten_dn']); ?></strong>
            </div>

            <a href="../../auth/logout.php" class="logout-btn">
                <i class="fa-solid fa-right-from-bracket"></i> Đăng xuất
            </a>
        </div>

        <!-- ACCOUNTS MANAGEMENT CONTENT -->
        <?php include '../../views/accounts_content.php'; ?>

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom Scripts -->
    <script>
        // Initialize DataTable
        $(document).ready(function() {
            $('#accountsTable').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.13.4/i18n/vi.json"
                },
                "pageLength": 25,
                "order": [[ 1, "asc" ]]
            });
        });

        // Handle role change
        function changeRole(accountId, currentRole) {
            const newRole = prompt('Nhập vai trò mới (1=Admin, 2=Nhà tuyển dụng, 3=Ứng viên):', currentRole);
            if (newRole && newRole >= 1 && newRole <= 3) {
                window.location.href = `index.php?action=change_role&account_id=${accountId}&new_role=${newRole}`;
            }
        }

        // Handle account lock/unlock
        function toggleLock(accountId, currentStatus) {
            const action = currentStatus === 'active' ? 'lock' : 'unlock';
            if (confirm(`Bạn có chắc muốn ${action === 'lock' ? 'khóa' : 'mở khóa'} tài khoản này?`)) {
                window.location.href = `index.php?action=${action}&account_id=${accountId}`;
            }
        }
    </script>

</body>
</html>