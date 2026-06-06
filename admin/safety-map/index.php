<?php
$page_title = "Bản đồ an toàn";
$page_heading = "Bản đồ an toàn học đường";
include __DIR__ . "/../../includes/admin-layout-start.php";
require_once __DIR__ . "/../../includes/technology-stack.php";
?>
<div class="module-grid">
    <a class="module-card" href="heatmap.php"><h3>Heatmap</h3><p>Hiển thị khu vực nguy cơ bằng bản đồ nhiệt.</p></a>
    <a class="module-card" href="locations.php"><h3>Khu vực</h3><p>Quản lý hành lang, sân trường, nhà vệ sinh và các điểm nóng.</p></a>
    <a class="module-card" href="reports.php"><h3>Báo cáo</h3><p>Xem dữ liệu học sinh đánh dấu và tần suất rủi ro.</p></a>
</div>

<?php edusafe_render_tech_stack("safety_map"); ?>

<?php include __DIR__ . "/../../includes/admin-layout-end.php"; ?>
