<?php
$page_title = "Cảnh báo sớm";
$page_heading = "Cảnh báo rủi ro có xác minh";
include __DIR__ . "/../../includes/admin-layout-start.php";

$message = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $alert_id = intval($_POST["alert_id"] ?? 0);
    $action = $_POST["action"] ?? "update";
    $status = $_POST["status"] ?? "Cho xac minh";
    $review_note = trim($_POST["review_note"] ?? "");
    $allowed = ["Cho xac minh", "Dang xu ly", "Da xac minh", "Can thiep khan cap", "Dong"];
    if ($action === "delete_all" && ($_SESSION["role"] ?? "") === "admin") {
        mysqli_query($conn, "DELETE FROM alerts");
        $message = "Đã xóa toàn bộ cảnh báo.";
    } elseif ($action === "delete_verified" && $alert_id > 0 && ($_SESSION["role"] ?? "") === "admin") {
        $stmt = mysqli_prepare($conn, "DELETE FROM alerts WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $alert_id);
        mysqli_stmt_execute($stmt);
        $message = "Đã xóa cảnh báo.";
    } elseif ($alert_id > 0 && in_array($status, $allowed, true)) {
        $verified_by = $_SESSION["admin"] ?? "admin";
        $stmt = mysqli_prepare($conn, "UPDATE alerts SET status = ?, review_note = ?, verified_by = ?, verified_at = NOW() WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "sssi", $status, $review_note, $verified_by, $alert_id);
        mysqli_stmt_execute($stmt);

        $stmt = mysqli_prepare(
            $conn,
            "UPDATE risk_assessments ra
             JOIN alerts a ON a.assessment_id = ra.id
             SET ra.review_status = ?, ra.reviewed_by = ?, ra.reviewed_at = NOW()
             WHERE a.id = ?"
        );
        mysqli_stmt_bind_param($stmt, "ssi", $status, $verified_by, $alert_id);
        mysqli_stmt_execute($stmt);
        $message = "Đã cập nhật trạng thái xác minh.";
    }
}

$low = fetch_one($conn, "SELECT COUNT(*) total FROM risk_assessments WHERE risk_score < 40")["total"] ?? 0;
$medium = fetch_one($conn, "SELECT COUNT(*) total FROM risk_assessments WHERE risk_score BETWEEN 40 AND 70")["total"] ?? 0;
$high = fetch_one($conn, "SELECT COUNT(*) total FROM risk_assessments WHERE risk_score > 70")["total"] ?? 0;
$pending = fetch_one($conn, "SELECT COUNT(*) total FROM alerts WHERE status IN ('Cho xac minh','Dang xu ly','Can thiep khan cap')")["total"] ?? 0;

$rows = mysqli_query(
    $conn,
    "SELECT a.*, ra.content_excerpt, ra.negative_score, ra.stress_score, ra.bullying_score, ra.suicide_score, ra.factors
     FROM alerts a
     LEFT JOIN risk_assessments ra ON ra.id = a.assessment_id
     ORDER BY
        CASE a.alert_level WHEN 'Cao' THEN 1 WHEN 'Trung binh' THEN 2 ELSE 3 END,
        a.risk_score DESC,
        a.created_at DESC"
);
?>

<?php if ($message) echo "<div class='success'>" . h($message) . "</div>"; ?>

<div class="cards">
    <div class="card"><h3>Nguy cơ thấp</h3><p><?php echo intval($low); ?></p></div>
    <div class="card"><h3>Nguy cơ trung bình</h3><p><?php echo intval($medium); ?></p></div>
    <div class="card"><h3>Nguy cơ cao</h3><p><?php echo intval($high); ?></p></div>
    <div class="card"><h3>Chờ xác minh</h3><p><?php echo intval($pending); ?></p></div>
</div>

<section class="dashboard-panel">
    <div class="panel-heading">
        <div>
            <span class="eyebrow">AI phát hiện - con người xác minh</span>
            <h2>Hàng đợi can thiệp</h2>
        </div>
        <a class="soft-action" href="high-risk.php">Top nguy cơ cao</a>
        <?php if (($_SESSION["role"] ?? "") === "admin") { ?>
            <form method="POST" onsubmit="return confirm('Xóa toàn bộ cảnh báo?');">
                <input type="hidden" name="action" value="delete_all">
                <button class="danger-button" type="submit">Xóa tất cả</button>
            </form>
        <?php } ?>
    </div>

    <div class="table-wrap">
        <table>
            <tr>
                <th>Nguồn</th>
                <th>Học sinh/Lớp</th>
                <th>Rủi ro</th>
                <th>Tín hiệu AI</th>
                <th>Gợi ý xử lý</th>
                <th>Trạng thái xác minh</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($rows)) { ?>
                <tr>
                    <td>
                        <strong><?php echo h(source_type_label($row["source_type"])); ?></strong><br>
                        <small><?php echo h($row["created_at"]); ?></small>
                    </td>
                    <td>
                        <strong><?php echo h($row["student_code"] ?: "Ẩn danh"); ?></strong><br>
                        <small><?php echo h($row["class_name"] ?: "Chưa rõ lớp"); ?></small>
                    </td>
                    <td>
                        <span class="risk-badge"><?php echo intval($row["risk_score"]); ?>%</span><br>
                        <small><?php echo h(risk_level_label($row["alert_level"])); ?></small>
                    </td>
                    <td>
                        <small>
                            Tiêu cực: <?php echo intval($row["negative_score"]); ?>,
                            Căng thẳng: <?php echo intval($row["stress_score"]); ?>,
                            Bắt nạt: <?php echo intval($row["bullying_score"]); ?>,
                            Khủng hoảng: <?php echo intval($row["suicide_score"]); ?>
                        </small>
                        <p><?php echo h($row["content_excerpt"]); ?></p>
                        <?php if (!empty($row["factors"])) { ?><small>Yếu tố: <?php echo h($row["factors"]); ?></small><?php } ?>
                    </td>
                    <td><?php echo h($row["recommendation"]); ?></td>
                    <td>
                        <form class="inline-review-form" method="POST">
                            <input type="hidden" name="action" value="update">
                            <input type="hidden" name="alert_id" value="<?php echo intval($row["id"]); ?>">
                            <select name="status">
                                <?php foreach (["Cho xac minh", "Dang xu ly", "Da xac minh", "Can thiep khan cap", "Dong"] as $status) { ?>
                                    <option value="<?php echo h($status); ?>" <?php echo $row["status"] === $status ? "selected" : ""; ?>>
                                        <?php echo h(risk_review_status_label($status)); ?>
                                    </option>
                                <?php } ?>
                            </select>
                            <textarea name="review_note" placeholder="Ghi chú xác minh"><?php echo h($row["review_note"] ?? ""); ?></textarea>
                            <button type="submit">Cập nhật</button>
                        </form>
                        <?php if (($_SESSION["role"] ?? "") === "admin") { ?>
                            <form class="inline-review-form" method="POST" onsubmit="return confirm('Xóa cảnh báo đã xác minh này?');">
                                <input type="hidden" name="action" value="delete_verified">
                                <input type="hidden" name="alert_id" value="<?php echo intval($row["id"]); ?>">
                                <button class="danger-button" type="submit">Xóa cảnh báo</button>
                            </form>
                        <?php } ?>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
</section>

<?php include __DIR__ . "/../../includes/admin-layout-end.php"; ?>
