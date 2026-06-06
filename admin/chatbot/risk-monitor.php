<?php
$page_title = "Risk Monitor";
$page_heading = "Phát hiện dấu hiệu nguy cơ từ hội thoại";
include __DIR__ . "/../../includes/admin-layout-start.php";

$rows = mysqli_query(
    $conn,
    "SELECT *
     FROM risk_assessments
     WHERE source_type = 'chatbot' AND risk_score >= 30
     ORDER BY risk_score DESC, created_at DESC"
);
?>
<div class="table-wrap">
    <table>
        <tr>
            <th>Mã HS</th>
            <th>Nội dung</th>
            <th>Risk</th>
            <th>Chỉ số AI</th>
            <th>Gợi ý xử lý</th>
        </tr>
        <?php while ($r = mysqli_fetch_assoc($rows)) { ?>
            <tr>
                <td><?php echo h($r["student_code"] ?: "Ẩn danh"); ?></td>
                <td><?php echo h($r["content_excerpt"]); ?></td>
                <td><span class="risk-badge"><?php echo intval($r["risk_score"]); ?>%</span></td>
                <td>
                    <small>Tiêu cực: <?php echo intval($r["negative_score"]); ?></small><br>
                    <small>Căng thẳng: <?php echo intval($r["stress_score"]); ?></small><br>
                    <small>Bắt nạt: <?php echo intval($r["bullying_score"]); ?></small><br>
                    <small>Khủng hoảng: <?php echo intval($r["suicide_score"]); ?></small>
                </td>
                <td><?php echo h($r["recommendation"]); ?></td>
            </tr>
        <?php } ?>
    </table>
</div>
<?php include __DIR__ . "/../../includes/admin-layout-end.php"; ?>
