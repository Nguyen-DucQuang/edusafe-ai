<?php
$page_title="Báo cáo tuần"; $page_heading="Báo cáo theo tuần";
include __DIR__ . "/../../includes/admin-layout-start.php";
$rows=mysqli_query($conn,"SELECT YEARWEEK(created_at,1) week, COUNT(*) total, ROUND(AVG(risk_score),1) risk_avg FROM surveys GROUP BY YEARWEEK(created_at,1) ORDER BY week DESC");
?>
<div class="table-wrap"><table><tr><th>Tuần</th><th>Số khảo sát</th><th>Risk TB</th><th>Khuyến nghị</th></tr><?php while($r=mysqli_fetch_assoc($rows)){ ?><tr><td><?php echo h($r["week"]); ?></td><td><?php echo intval($r["total"]); ?></td><td><?php echo h($r["risk_avg"]); ?></td><td><?php echo h(response_plan(intval($r["risk_avg"]))); ?></td></tr><?php } ?></table></div>
<?php include __DIR__ . "/../../includes/admin-layout-end.php"; ?>
