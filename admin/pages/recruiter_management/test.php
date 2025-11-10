<?php
// Test file for Recruiter Management functionality
require_once '../../config/config.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['admin_id'])) {
    die('Access denied: Admin login required');
}

echo "<h1>Recruiter Management Test</h1>";

// Test database connection
try {
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM nha_tuyen_dungs");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "<p>✅ Database connection successful. Total recruiters: " . $result['total'] . "</p>";
} catch (PDOException $e) {
    echo "<p>❌ Database error: " . $e->getMessage() . "</p>";
}

// Test companies table
try {
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM cong_tys WHERE trang_thai = 'active' AND xoa_luc IS NULL");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "<p>✅ Companies table accessible. Active companies: " . $result['total'] . "</p>";
} catch (PDOException $e) {
    echo "<p>❌ Companies table error: " . $e->getMessage() . "</p>";
}

// Test recruiter statistics
try {
    $stats = [
        'total_active' => $pdo->query("SELECT COUNT(*) FROM nha_tuyen_dungs WHERE trang_thai = 'active' AND xoa_luc IS NULL")->fetchColumn(),
        'total_locked' => $pdo->query("SELECT COUNT(*) FROM nha_tuyen_dungs WHERE trang_thai = 'locked' AND xoa_luc IS NULL")->fetchColumn(),
        'total_deleted' => $pdo->query("SELECT COUNT(*) FROM nha_tuyen_dungs WHERE xoa_luc IS NOT NULL")->fetchColumn(),
        'linked_companies' => $pdo->query("SELECT COUNT(*) FROM nha_tuyen_dungs WHERE cong_ty_id IS NOT NULL AND xoa_luc IS NULL")->fetchColumn(),
        'unlinked' => $pdo->query("SELECT COUNT(*) FROM nha_tuyen_dungs WHERE cong_ty_id IS NULL AND xoa_luc IS NULL")->fetchColumn()
    ];
    echo "<p>✅ Statistics calculated: Active: {$stats['total_active']}, Locked: {$stats['total_locked']}, Deleted: {$stats['total_deleted']}, Linked: {$stats['linked_companies']}, Unlinked: {$stats['unlinked']}</p>";
} catch (PDOException $e) {
    echo "<p>❌ Statistics error: " . $e->getMessage() . "</p>";
}

// Test recent recruiters
try {
    $stmt = $pdo->query("
        SELECT nt.recruiter_id, nt.ten, nt.email, nt.trang_thai, nt.ngay_tao, c.ten_cong_ty
        FROM nha_tuyen_dungs nt
        LEFT JOIN cong_tys c ON nt.cong_ty_id = c.cong_ty_id
        ORDER BY nt.ngay_tao DESC
        LIMIT 3
    ");
    $recruiters = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<p>✅ Recent recruiters loaded: " . count($recruiters) . " recruiters</p>";
    if (!empty($recruiters)) {
        echo "<ul>";
        foreach ($recruiters as $recruiter) {
            $company = $recruiter['ten_cong_ty'] ? " ({$recruiter['ten_cong_ty']})" : " (Chưa liên kết)";
            echo "<li>{$recruiter['ten']} - {$recruiter['email']} {$company}</li>";
        }
        echo "</ul>";
    }
} catch (PDOException $e) {
    echo "<p>❌ Recent recruiters error: " . $e->getMessage() . "</p>";
}

// Test filtering functionality
try {
    $stmt = $pdo->prepare("
        SELECT COUNT(*) FROM nha_tuyen_dungs nt
        LEFT JOIN cong_tys c ON nt.cong_ty_id = c.cong_ty_id
        WHERE nt.xoa_luc IS NULL AND nt.trang_thai = ?
    ");
    $stmt->execute(['active']);
    $active_count = $stmt->fetchColumn();

    $stmt = $pdo->prepare("
        SELECT COUNT(*) FROM nha_tuyen_dungs nt
        WHERE nt.xoa_luc IS NULL AND nt.cong_ty_id IS NOT NULL
    ");
    $stmt->execute();
    $linked_count = $stmt->fetchColumn();

    echo "<p>✅ Filtering test passed: Active recruiters: {$active_count}, Linked recruiters: {$linked_count}</p>";
} catch (PDOException $e) {
    echo "<p>❌ Filtering test error: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<h2>Test Results Summary</h2>";
echo "<p>If all items above show ✅, the Recruiter Management system is ready to use.</p>";
echo "<p><a href='index.php'>← Back to Recruiter Management</a></p>";
?>