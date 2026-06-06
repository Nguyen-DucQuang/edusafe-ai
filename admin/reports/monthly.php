<?php
$page_title="Báo cáo tháng"; $page_heading="Báo cáo theo tháng";
include __DIR__ . "/../../includes/admin-layout-start.php";
$rows=mysqli_query($conn,"SELECT DATE_FORMAT(created_at,'%Y-%m') month, COUNT(*) total, ROUND(AVG(risk_score),1) risk_avg FROM surveys GROUP BY DATE_FORMAT(created_at,'%Y-%m') ORDER BY month DESC");
?>
<div class="table-wrap"><table><tr><th>Tháng</th><th>Số khảo sát</th><th>Risk TB</th><th>Khuyến nghị</th></tr><?php while($r=mysqli_fetch_assoc($rows)){ ?><tr><td><?php echo h($r["month"]); ?></td><td><?php echo intval($r["total"]); ?></td><td><?php echo h($r["risk_avg"]); ?></td><td><?php echo h(response_plan(intval($r["risk_avg"]))); ?></td></tr><?php } ?></table></div>
<?php include __DIR__ . "/../../includes/admin-layout-end.php"; ?>
