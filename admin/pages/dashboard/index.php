<?php
require_once '../../controllers/dashboard_logic.php';
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - Hệ thống tuyển dụng</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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

        .dashboard-box {
            background: white;
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .stat-card.success {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }

        .stat-card.warning {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        .stat-card.info {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }

        .stat-card.danger {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 1rem;
            opacity: 0.9;
        }

        .chart-container {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="brand">ADMIN PANEL</div>

        <a href="index.php" class="menu-item active"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
        <a href="../accounts/index.php" class="menu-item"><i class="fa-solid fa-user"></i> Quản lý tài khoản</a>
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

        <!-- DASHBOARD CONTENT -->
        <?php include '../../views/dashboard_content.php'; ?>

    </div>

</body>
</html>