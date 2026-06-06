<?php
$page_title="Kiểm tra cảm xúc"; $page_heading="Kiểm tra cảm xúc học sinh";
include __DIR__ . "/../../includes/admin-layout-start.php";
$rows=mysqli_query($conn,"SELECT emotion, COUNT(*) total, ROUND(AVG(risk_score),1) risk_avg FROM chatbot_conversations GROUP BY emotion");
?>
<div class="table-wrap"><table><tr><th>Cảm xúc</th><th>Số lượt</th><th>Risk TB</th></tr><?php while($r=mysqli_fetch_assoc($rows)){ ?><tr><td><?php echo h($r["emotion"]); ?></td><td><?php echo intval($r["total"]); ?></td><td><?php echo h($r["risk_avg"]); ?></td></tr><?php } ?></table></div>
<?php include __DIR__ . "/../../includes/admin-layout-end.php"; ?>
