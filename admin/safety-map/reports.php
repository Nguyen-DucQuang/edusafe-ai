<?php
$page_title = "Báo cáo bản đồ an toàn";
$page_heading = "Báo cáo khu vực học sinh cảm thấy không an toàn";
include __DIR__ . "/../../includes/admin-layout-start.php";

$current_role = $_SESSION["role"] ?? "admin";
if ($_SERVER["REQUEST_METHOD"] === "POST" && $current_role === "admin") {
    $action = $_POST["action"] ?? "";
    if ($action === "delete") {
        $id = intval($_POST["id"] ?? 0);
        mysqli_query($conn, "DELETE FROM area_marks WHERE id = $id");
        echo "<div class='success'>Đã xóa báo cáo khu vực.</div>";
    } elseif ($action === "delete_report") {
        $id = intval($_POST["id"] ?? 0);
        mysqli_query($conn, "DELETE FROM alerts WHERE source_type = 'anonymous_report' AND source_id = $id");
        mysqli_query($conn, "DELETE FROM risk_assessments WHERE source_type = 'anonymous_report' AND source_id = $id");
        mysqli_query($conn, "DELETE FROM reports WHERE id = $id");
        echo "<div class='success'>Đã xóa phản ánh ẩn danh.</div>";
    } elseif ($action === "delete_all") {
        mysqli_query($conn, "DELETE FROM area_marks");
        mysqli_query($conn, "DELETE FROM alerts WHERE source_type = 'anonymous_report'");
        mysqli_query($conn, "DELETE FROM risk_assessments WHERE source_type = 'anonymous_report'");
        mysqli_query($conn, "DELETE FROM reports");
        echo "<div class='success'>Đã xóa toàn bộ báo cáo khu vực.</div>";
    }
}
$rows = mysqli_query($conn, "SELECT * FROM area_marks ORDER BY created_at DESC");
$anonymous_reports = mysqli_query($conn, "SELECT * FROM reports ORDER BY created_at DESC");
?>
<?php if ($current_role === "admin") { ?><form method="POST" onsubmit="return confirm('Xóa toàn bộ báo cáo bản đồ an toàn?');"><input type="hidden" name="action" value="delete_all"><button class="danger-button" type="submit">Xóa tất cả</button></form><?php } ?>
<div class="table-wrap"><table><tr><th>ID</th><th>Lớp</th><th>Khu vực</th><th>Lý do</th><th>Thời gian</th><?php if ($current_role === "admin") { ?><th>Thao tác</th><?php } ?></tr><?php while($r=mysqli_fetch_assoc($rows)){ ?><tr><td><?php echo intval($r["id"]); ?></td><td><?php echo h($r["class_name"]); ?></td><td><?php echo h($r["area"]); ?></td><td><?php echo h($r["reason"]); ?></td><td><?php echo h($r["created_at"]); ?></td><?php if ($current_role === "admin") { ?><td><form method="POST" onsubmit="return confirm('Xóa báo cáo này?');"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?php echo intval($r["id"]); ?>"><button class="danger-button" type="submit">Xóa</button></form></td><?php } ?></tr><?php } ?></table></div>
<section class="dashboard-panel">
    <div class="panel-heading"><div><span class="eyebrow">Phản ánh ẩn danh</span><h2>Nội dung phản ánh</h2></div></div>
    <div class="table-wrap"><table><tr><th>ID</th><th>Lớp</th><th>Khu vực</th><th>Nội dung</th><th>Mức độ</th><th>Thời gian</th><?php if ($current_role === "admin") { ?><th>Thao tác</th><?php } ?></tr><?php while($r=mysqli_fetch_assoc($anonymous_reports)){ ?><tr><td><?php echo intval($r["id"]); ?></td><td><?php echo h($r["class_name"]); ?></td><td><?php echo h($r["area"]); ?></td><td><?php echo h($r["content"]); ?></td><td><?php echo h($r["severity"]); ?></td><td><?php echo h($r["created_at"]); ?></td><?php if ($current_role === "admin") { ?><td><form method="POST" onsubmit="return confirm('Xóa phản ánh này?');"><input type="hidden" name="action" value="delete_report"><input type="hidden" name="id" value="<?php echo intval($r["id"]); ?>"><button class="danger-button" type="submit">Xóa</button></form></td><?php } ?></tr><?php } ?></table></div>
</section>
<?php include __DIR__ . "/../../includes/admin-layout-end.php"; ?>
