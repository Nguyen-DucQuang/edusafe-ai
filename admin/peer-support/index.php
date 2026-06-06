<?php
$page_title = "Hỗ trợ bạn bè";
$page_heading = "Tổng quan hỗ trợ bạn bè";
include __DIR__ . "/../../includes/admin-layout-start.php";
require_once __DIR__ . "/../../includes/technology-stack.php";

mysqli_query($conn, "ALTER TABLE peer_support_requests ADD COLUMN IF NOT EXISTS assigned_to VARCHAR(80) NULL AFTER status");
mysqli_query($conn, "ALTER TABLE peer_support_requests ADD COLUMN IF NOT EXISTS assigned_mentor_id INT NULL AFTER assigned_to");
mysqli_query($conn, "ALTER TABLE peer_support_requests ADD COLUMN IF NOT EXISTS priority VARCHAR(30) DEFAULT 'Bình thường' AFTER assigned_mentor_id");
mysqli_query($conn, "ALTER TABLE peer_support_requests ADD COLUMN IF NOT EXISTS admin_note TEXT NULL AFTER priority");
mysqli_query($conn, "ALTER TABLE peer_support_requests ADD COLUMN IF NOT EXISTS assigned_by VARCHAR(80) NULL AFTER admin_note");

$current_role = $_SESSION["role"] ?? "admin";
$current_user = $_SESSION["admin"] ?? "";
$safe_user = mysqli_real_escape_string($conn, $current_user);
$scope_filter = $current_role === "super_admin" ? "WHERE assigned_to = '$safe_user' OR assigned_to IS NULL OR assigned_to = ''" : "";

$total = fetch_one($conn, "SELECT COUNT(*) total FROM peer_support_requests $scope_filter")["total"] ?? 0;
$urgent_where = $scope_filter ? $scope_filter . " AND priority = 'Cao'" : "WHERE priority = 'Cao'";
$urgent = fetch_one($conn, "SELECT COUNT(*) total FROM peer_support_requests $urgent_where")["total"] ?? 0;
$mentors = fetch_one($conn, "SELECT COUNT(*) total FROM peer_mentors")["total"] ?? 0;
?>

<div class="cards">
    <div class="card"><h3>Yêu cầu hỗ trợ</h3><p><?php echo intval($total); ?></p></div>
    <div class="card"><h3>Ưu tiên cao</h3><p><?php echo intval($urgent); ?></p></div>
    <div class="card"><h3>Mentor Hỗ Trợ</h3><p><?php echo intval($mentors); ?></p></div>
</div>

<div class="module-grid">
    <a class="module-card" href="requests.php"><h3>Yêu cầu hỗ trợ</h3><p><?php echo $current_role === "super_admin" ? "Xem các yêu cầu hỗ trợ được gửi tới Super Admin." : "Gửi và theo dõi yêu cầu hỗ trợ cho Super Admin."; ?></p></a>
    <a class="module-card" href="mentors.php"><h3>Mentor Hỗ Trợ</h3><p>Quản lý danh sách Mentor Hỗ Trợ.</p></a>
    <?php if ($current_role !== "student") { ?>
        <a class="module-card" href="matching.php"><h3>Gợi ý ghép mentor</h3><p>Gợi ý ghép người cần hỗ trợ với Mentor Hỗ Trợ phù hợp.</p></a>
        <a class="module-card" href="reports.php"><h3>Báo cáo</h3><p>Đánh giá hiệu quả chương trình hỗ trợ bạn bè.</p></a>
    <?php } ?>
</div>

<?php edusafe_render_tech_stack("peer_support"); ?>

<?php include __DIR__ . "/../../includes/admin-layout-end.php"; ?>