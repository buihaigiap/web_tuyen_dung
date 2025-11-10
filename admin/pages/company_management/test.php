<?php
// Test file for Company Management functionality
require_once '../../config/config.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['admin_id'])) {
    die('Access denied: Admin login required');
}

echo "<h1>Company Management Test</h1>";

// Test database connection
try {
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM cong_tys");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "<p>✅ Database connection successful. Total companies: " . $result['total'] . "</p>";
} catch (PDOException $e) {
    echo "<p>❌ Database error: " . $e->getMessage() . "</p>";
}

// Test file upload directory
$uploadDir = '../../uploads/company/';
if (is_dir($uploadDir) && is_writable($uploadDir)) {
    echo "<p>✅ Upload directory exists and is writable: " . realpath($uploadDir) . "</p>";
} else {
    echo "<p>❌ Upload directory issue: " . realpath($uploadDir) . "</p>";
    if (!is_dir($uploadDir)) {
        echo "<p>Creating upload directory...</p>";
        if (mkdir($uploadDir, 0755, true)) {
            echo "<p>✅ Upload directory created successfully</p>";
        } else {
            echo "<p>❌ Failed to create upload directory</p>";
        }
    }
}

// Test required functions
$requiredFunctions = ['imagecreatefromjpeg', 'imagecreatefrompng', 'imagecreatefromgif'];
foreach ($requiredFunctions as $func) {
    if (function_exists($func)) {
        echo "<p>✅ PHP function available: $func</p>";
    } else {
        echo "<p>⚠️ PHP function not available: $func</p>";
    }
}

// Test company statistics
try {
    $stats = [
        'total_active' => $pdo->query("SELECT COUNT(*) FROM cong_tys WHERE trang_thai = 'active' AND xoa_luc IS NULL")->fetchColumn(),
        'total_pending' => $pdo->query("SELECT COUNT(*) FROM cong_tys WHERE trang_thai = 'pending' AND xoa_luc IS NULL")->fetchColumn(),
        'total_deleted' => $pdo->query("SELECT COUNT(*) FROM cong_tys WHERE xoa_luc IS NOT NULL")->fetchColumn()
    ];
    echo "<p>✅ Statistics loaded: Active: {$stats['total_active']}, Pending: {$stats['total_pending']}, Deleted: {$stats['total_deleted']}</p>";
} catch (PDOException $e) {
    echo "<p>❌ Statistics error: " . $e->getMessage() . "</p>";
}

// Test recent companies
try {
    $stmt = $pdo->query("SELECT cong_ty_id, ten_cong_ty, email, trang_thai, ngay_tao FROM cong_tys ORDER BY ngay_tao DESC LIMIT 3");
    $companies = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<p>✅ Recent companies loaded: " . count($companies) . " companies</p>";
    if (!empty($companies)) {
        echo "<ul>";
        foreach ($companies as $company) {
            echo "<li>{$company['ten_cong_ty']} ({$company['trang_thai']})</li>";
        }
        echo "</ul>";
    }
} catch (PDOException $e) {
    echo "<p>❌ Recent companies error: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<h2>Test Results Summary</h2>";
echo "<p>If all items above show ✅, the Company Management system is ready to use.</p>";
echo "<p><a href='index.php'>← Back to Company Management</a></p>";
?>