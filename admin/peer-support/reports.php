<?php
$page_title="Báo cáo hỗ trợ bạn bè"; $page_heading="Báo cáo hiệu quả hỗ trợ bạn bè";
include __DIR__ . "/../../includes/admin-layout-start.php";
$rows=mysqli_query($conn,"SELECT severity, status, COUNT(*) total FROM peer_support_requests GROUP BY severity,status");
?>
<div class="table-wrap"><table><tr><th>Mức độ</th><th>Trạng thái</th><th>Số lượng</th></tr><?php while($r=mysqli_fetch_assoc($rows)){ ?><tr><td><?php echo h($r["severity"]); ?></td><td><?php echo h($r["status"]); ?></td><td><?php echo intval($r["total"]); ?></td></tr><?php } ?></table></div>
<?php include __DIR__ . "/../../includes/admin-layout-end.php"; ?>
