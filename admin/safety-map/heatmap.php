<?php
$page_title="Bản đồ nhiệt an toàn"; $page_heading="Bản đồ nhiệt khu vực nguy cơ";
include __DIR__ . "/../../includes/admin-layout-start.php";
$rows=mysqli_query($conn,"SELECT area, COUNT(*) total FROM (SELECT area FROM area_marks UNION ALL SELECT area FROM reports) x GROUP BY area ORDER BY total DESC");
?>
<div class="mini-chart"><?php while($r=mysqli_fetch_assoc($rows)){ $w=min(100,intval($r["total"])*18); ?><div class="bar-row"><span><?php echo h($r["area"]); ?></span><div class="bar-track"><div class="bar-fill danger-fill" style="width:<?php echo $w; ?>%"></div></div><strong><?php echo intval($r["total"]); ?></strong></div><?php } ?></div>
<?php include __DIR__ . "/../../includes/admin-layout-end.php"; ?>
