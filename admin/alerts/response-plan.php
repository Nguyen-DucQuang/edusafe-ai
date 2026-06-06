<?php
$page_title = "Gợi ý hướng xử lý";
$page_heading = "Kế hoạch phản hồi theo mức rủi ro";
include __DIR__ . "/../../includes/admin-layout-start.php";

$rows = mysqli_query(
    $conn,
    "SELECT class_name, alert_level, COUNT(*) total, ROUND(AVG(risk_score),1) risk_avg
     FROM risk_assessments
     GROUP BY class_name, alert_level
     ORDER BY risk_avg DESC, total DESC"
);
?>
<div class="table-wrap">
    <table>
        <tr>
            <th>Lớp/Nhóm</th>
            <th>Mức</th>
            <th>Số tín hiệu</th>
            <th>Risk TB</th>
            <th>Kế hoạch phản hồi</th>
        </tr>
        <?php while ($r = mysqli_fetch_assoc($rows)) { ?>
            <tr>
                <td><?php echo h($r["class_name"] ?: "Chưa rõ"); ?></td>
                <td><?php echo h(risk_level_label($r["alert_level"])); ?></td>
                <td><?php echo intval($r["total"]); ?></td>
                <td><?php echo h($r["risk_avg"]); ?></td>
                <td><?php echo h(risk_recommendation(intval($r["risk_avg"]))); ?></td>
            </tr>
        <?php } ?>
    </table>
</div>
<?php include __DIR__ . "/../../includes/admin-layout-end.php"; ?>
