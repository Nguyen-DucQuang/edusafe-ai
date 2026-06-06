<?php
$page_title = "Danh sách nguy cơ cao";
$page_heading = "Top học sinh/khu vực cần xác minh";
include __DIR__ . "/../../includes/admin-layout-start.php";

$current_role = $_SESSION["role"] ?? "admin";
if ($_SERVER["REQUEST_METHOD"] === "POST" && $current_role === "admin") {
    $action = $_POST["action"] ?? "";
    if ($action === "delete") {
        $assessment_id = intval($_POST["assessment_id"] ?? 0);
        mysqli_query($conn, "DELETE FROM alerts WHERE assessment_id = $assessment_id");
        mysqli_query($conn, "DELETE FROM risk_assessments WHERE id = $assessment_id");
        echo "<div class='success'>Đã xóa đánh giá nguy cơ.</div>";
    } elseif ($action === "delete_high") {
        mysqli_query($conn, "DELETE a FROM alerts a JOIN risk_assessments ra ON ra.id = a.assessment_id WHERE ra.risk_score >= 60");
        mysqli_query($conn, "DELETE FROM risk_assessments WHERE risk_score >= 60");
        echo "<div class='success'>Đã xóa toàn bộ đánh giá nguy cơ cao.</div>";
    }
}

$rows = mysqli_query(
    $conn,
    "SELECT ra.*, a.id AS alert_id, a.status
     FROM risk_assessments ra
     LEFT JOIN alerts a ON a.assessment_id = ra.id
     WHERE ra.risk_score >= 60
     ORDER BY ra.risk_score DESC, ra.created_at DESC"
);
?>
<?php if ($current_role === "admin") { ?>
    <form method="POST" onsubmit="return confirm('Xóa toàn bộ đánh giá nguy cơ cao?');">
        <input type="hidden" name="action" value="delete_high">
        <button class="danger-button" type="submit">Xóa tất cả nguy cơ cao</button>
    </form>
<?php } ?>
<div class="table-wrap">
    <table>
        <tr><th>Nguồn</th><th>Học sinh</th><th>Lớp</th><th>Rủi ro</th><th>Nguyên nhân gốc rễ</th><th>Gợi ý xử lý</th><th>Trạng thái</th><?php if ($current_role === "admin") { ?><th>Thao tác</th><?php } ?></tr>
        <?php while ($r = mysqli_fetch_assoc($rows)) { ?>
            <tr>
                <td><?php echo h(source_type_label($r["source_type"])); ?></td>
                <td><?php echo h($r["student_code"] ?: "Ẩn danh"); ?></td>
                <td><?php echo h($r["class_name"] ?: "Chưa rõ"); ?></td>
                <td><span class="risk-badge"><?php echo intval($r["risk_score"]); ?>%</span></td>
                <td><?php echo h($r["factors"] ?: "Cần chuyên viên khai thác thêm"); ?><p><?php echo h($r["content_excerpt"]); ?></p></td>
                <td><?php echo h($r["recommendation"]); ?></td>
                <td><?php echo h(risk_review_status_label($r["status"] ?? $r["review_status"])); ?></td>
                <?php if ($current_role === "admin") { ?>
                    <td><form method="POST" onsubmit="return confirm('Xóa đánh giá nguy cơ này?');"><input type="hidden" name="action" value="delete"><input type="hidden" name="assessment_id" value="<?php echo intval($r["id"]); ?>"><button class="danger-button" type="submit">Xóa</button></form></td>
                <?php } ?>
            </tr>
        <?php } ?>
    </table>
</div>
<?php include __DIR__ . "/../../includes/admin-layout-end.php"; ?>